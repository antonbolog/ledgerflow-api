<?php

declare(strict_types=1);

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Modules\Merchant\Application\Identity\DisposableMerchantAccess;
use Modules\Merchant\Infrastructure\Persistence\Eloquent\OAuthClient;
use Modules\Payments\Infrastructure\Console\SmokePaymentCommand;
use Modules\Payments\Infrastructure\Relay\OutboxRelay;
use Modules\Payments\Infrastructure\Relay\RelayOutcome;
use Modules\Payments\Tests\Integration\IntegrationDatabase;
use Modules\Payments\Tests\Support\RelayTransport;
use Symfony\Component\Console\Output\BufferedOutput;

beforeEach(function (): void {
    IntegrationDatabase::ensureSchema();
    IntegrationDatabase::register();
    IntegrationDatabase::refuseIfWrapped();
    IntegrationDatabase::truncate();
    RelayTransport::configure();

    expect(RelayTransport::databaseNumber())->toBe(RelayTransport::DATABASE)
        ->and(RelayTransport::existingKeys(RelayTransport::clientPrefix()))->toBe([]);

    $this->clientIds = [];
    OAuthClient::created(fn (OAuthClient $client) => $this->clientIds[] = (string) $client->getKey());
});

afterEach(function (): void {
    RelayTransport::teardown();
    IntegrationDatabase::rollbackOpenTransactions();
    IntegrationDatabase::releaseLocks();
    DB::table('oauth_access_tokens')->whereIn('client_id', $this->clientIds)->delete();
    DB::table('oauth_clients')->whereIn('id', $this->clientIds)->delete();
    IntegrationDatabase::truncate();
    IntegrationDatabase::disconnectAll();
});

it('proves one payment through the real API, relay and consumer', function (): void {
    config([
        'payments.smoke' => ['enabled' => true, 'https_required' => true],
        'app.url' => 'https://api.smoke.test',
    ]);

    // An HTTP bridge, not a network: each request the command sends enters the real kernel.
    $exchanges = [];
    Http::fake(function (Request $request) use (&$exchanges) {
        Auth::forgetGuards();

        $server = ['CONTENT_TYPE' => 'application/json'];

        foreach (array_keys($request->headers()) as $name) {
            $server['HTTP_'.strtoupper(str_replace('-', '_', $name))] = $request->header($name)[0];
        }

        $response = test()->call(
            $request->method(),
            (string) parse_url($request->url(), PHP_URL_PATH),
            server: $server,
            content: $request->body(),
        );
        $exchanges[] = [$request->method(), $response->getStatusCode(), $response->json()];

        return Http::response((string) $response->getContent(), $response->getStatusCode());
    });

    // The first query finds the payment pending; the relay and the consumer run while the command waits.
    app()->instance(SmokePaymentCommand::class, new SmokePaymentCommand(
        static fn (): DisposableMerchantAccess => resolve(DisposableMerchantAccess::class),
        resolve(HttpFactory::class),
        static fn (): int => (int) hrtime(true),
        static function (int $seconds): void {
            expect(resolve(OutboxRelay::class)->relayOne())->toBe(RelayOutcome::Published)
                ->and(RelayTransport::size())->toBe(1);

            $job = Queue::connection(RelayTransport::QUEUE_CONNECTION)->pop(RelayTransport::QUEUE);
            $job?->fire();
        },
    ));

    $output = new BufferedOutput;
    $exit = Artisan::call('payments:smoke', [], $output);

    expect($output->fetch())->toBe(implode("\n", [
        'CHECK smoke-config PASS',
        'CHECK smoke-identity PASS',
        '202',
        'CHECK smoke-payment PASS',
        '202',
        '200',
        'CHECK smoke-projection PASS',
        'CHECK smoke-revocation PASS',
        '',
    ]))->and($exit)->toBe(0);

    $details = DB::connection(IntegrationDatabase::OBSERVER)->table('payment_details')->sole();
    [$post, $pending, $projected] = $exchanges;

    expect(array_column($exchanges, 0))->toBe(['POST', 'GET', 'GET'])
        ->and($pending[2]['status'])->toBe('projection_pending')
        ->and($projected[2]['payment_id'])->toBe($post[2]['payment_id'])
        ->and($projected[2]['amount_minor'])->toBe((int) $details->amount_minor)
        ->and($projected[2]['currency'])->toBe($details->currency)
        ->and($this->clientIds)->toHaveCount(1);

    $observer = DB::connection(IntegrationDatabase::OBSERVER);

    expect((bool) $observer->table('oauth_clients')->where('id', $this->clientIds[0])->sole()->revoked)->toBeTrue()
        ->and((bool) $observer->table('oauth_access_tokens')->where('client_id', $this->clientIds[0])->sole()->revoked)->toBeTrue();
});
