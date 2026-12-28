<?php

declare(strict_types=1);

use Illuminate\Database\Events\TransactionCommitted;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Modules\Merchant\Application\Identity\DisposableMerchantAccess;
use Modules\Merchant\Infrastructure\Persistence\Eloquent\Merchant;
use Modules\Merchant\Infrastructure\Persistence\Eloquent\OAuthClient;
use Modules\Merchant\Infrastructure\Persistence\Eloquent\User;

const DISPOSABLE_ACCESS_OBSERVER = 'pgsql_merchant_disposable_observer';

/** @return array{token: bool, client: bool} */
function observedDisposableFlags(string $clientId): array
{
    $observer = DB::connection(DISPOSABLE_ACCESS_OBSERVER);

    return [
        'token' => (bool) $observer->table('oauth_access_tokens')->where('client_id', $clientId)->sole()->revoked,
        'client' => (bool) $observer->table('oauth_clients')->where('id', $clientId)->sole()->revoked,
    ];
}

beforeEach(function (): void {
    if (! Schema::hasTable('oauth_clients')) {
        Artisan::call('migrate', ['--force' => true]);
    }

    config(['database.connections.'.DISPOSABLE_ACCESS_OBSERVER => config('database.connections.pgsql')]);
    DB::purge(DISPOSABLE_ACCESS_OBSERVER);

    $this->clientIds = [];
    $this->userIds = [];
    $this->merchantIds = [];

    OAuthClient::created(fn (OAuthClient $client) => $this->clientIds[] = (string) $client->getKey());
    User::created(fn (User $user) => $this->userIds[] = $user->id);
    Merchant::created(fn (Merchant $merchant) => $this->merchantIds[] = $merchant->id);
});

afterEach(function (): void {
    try {
        $observer = DB::connection(DISPOSABLE_ACCESS_OBSERVER);

        while ($observer->transactionLevel() > 0) {
            $observer->rollBack();
        }
    } catch (Throwable) {
        // Already released; never mask the test's own failure.
    }

    DB::purge(DISPOSABLE_ACCESS_OBSERVER);
    DB::statement('set lock_timeout = default');
    DB::table('oauth_access_tokens')->whereIn('client_id', $this->clientIds)->delete();
    DB::table('oauth_clients')->whereIn('id', $this->clientIds)->delete();
    DB::table('users')->whereIn('id', $this->userIds)->delete();
    DB::table('merchants')->whereIn('id', $this->merchantIds)->delete();
});

it('revokes access whose commit landed although issuing failed', function (): void {
    $access = resolve(DisposableMerchantAccess::class);
    $observedAtFailure = null;

    // The backend dies right after its COMMIT, so the caller fails and revocation has to reconnect.
    Event::listen(TransactionCommitted::class, function () use (&$observedAtFailure): void {
        if ($observedAtFailure !== null) {
            return;
        }

        $observedAtFailure = observedDisposableFlags($this->clientIds[0]);
        $backend = DB::selectOne('select pg_backend_pid() as pid');
        DB::connection(DISPOSABLE_ACCESS_OBSERVER)->select('select pg_terminate_backend(?, 5000)', [$backend->pid]);

        throw new RuntimeException('injected after the commit');
    });

    expect(fn () => $access->issue())->toThrow(RuntimeException::class, 'injected after the commit')
        ->and($observedAtFailure)->toBe(['token' => false, 'client' => false]);

    $access->revoke();

    expect(observedDisposableFlags($this->clientIds[0]))->toBe(['token' => true, 'client' => true]);
});

it('gives up on a locked client row after its statement limit and keeps the token update out', function (): void {
    $access = resolve(DisposableMerchantAccess::class);
    $access->issue();
    [$clientId] = $this->clientIds;

    $contender = DB::connection(DISPOSABLE_ACCESS_OBSERVER);
    $contender->beginTransaction();
    $contender->select('select id from oauth_clients where id = ? for update', [$clientId]);

    // Only a missing statement limit reaches this one, which then fails the SQLSTATE below instead of hanging.
    DB::statement("set lock_timeout = '15s'");

    $thrown = null;
    $startedAt = hrtime(true);

    try {
        $access->revoke();
    } catch (QueryException $exception) {
        $thrown = $exception;
    }

    $elapsedMs = (hrtime(true) - $startedAt) / 1_000_000;

    expect($thrown?->getCode())->toBe('57014')
        ->and($thrown?->getSql())->toContain('oauth_clients')
        ->and($elapsedMs)->toBeGreaterThanOrEqual(5_000)->toBeLessThan(15_000)
        ->and(observedDisposableFlags($clientId))->toBe(['token' => false, 'client' => false])
        ->and(DB::selectOne('show statement_timeout')->statement_timeout)->toBe('0');

    $contender->rollBack();
    $access->revoke();

    expect(observedDisposableFlags($clientId))->toBe(['token' => true, 'client' => true]);
});
