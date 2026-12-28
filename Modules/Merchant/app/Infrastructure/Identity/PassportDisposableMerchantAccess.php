<?php

declare(strict_types=1);

namespace Modules\Merchant\Infrastructure\Identity;

use Closure;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\ConnectionResolverInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;
use LogicException;
use Modules\Merchant\Application\Identity\DisposableMerchantAccess;
use Modules\Merchant\Infrastructure\Persistence\Eloquent\Merchant;
use Modules\Merchant\Infrastructure\Persistence\Eloquent\User;
use Override;
use RuntimeException;
use Throwable;

final class PassportDisposableMerchantAccess implements DisposableMerchantAccess
{
    private const string NAME = 'ledgerflow-disposable-access';

    private const int REVOCATION_STATEMENT_TIMEOUT_MS = 5_000;

    private ?string $clientId = null;

    public function __construct(
        private readonly ConnectionResolverInterface $connections,
        private readonly ClientRepository $clients,
    ) {}

    #[Override]
    public function issue(): string
    {
        if ($this->clientId !== null) {
            throw new LogicException('Revoke the previous disposable access before issuing another.');
        }

        $connection = $this->connections->connection();
        $this->refuseAnotherPassportConnection($connection);

        try {
            return $connection->transaction(fn (): string => $this->createAccess());
        } catch (QueryException $exception) {
            $sqlState = $exception->getCode();
        }

        // Thrown outside the catch and without a previous exception: a QueryException carries the bound
        // address and hashes, and its trace arguments can carry the plain client secret.
        throw new RuntimeException("Issuing disposable merchant access failed with SQLSTATE {$sqlState}.");
    }

    #[Override]
    public function revoke(): void
    {
        $clientId = $this->clientId;

        if ($clientId === null) {
            return;
        }

        $connection = $this->connections->connection();

        $connection->transaction(function () use ($connection, $clientId): void {
            $connection->statement('set local statement_timeout = '.self::REVOCATION_STATEMENT_TIMEOUT_MS);

            Passport::token()->newQuery()->where('client_id', $clientId)->update(['revoked' => true]);
            Passport::client()->newQuery()->whereKey($clientId)->update(['revoked' => true]);
        });

        $this->clientId = null;
    }

    private function createAccess(): string
    {
        $user = $this->withoutCredentials(fn (): User => $this->createUser());
        $clientId = $this->withoutCredentials(
            fn (): Client => $this->clients->createPersonalAccessGrantClient(self::NAME, $user->getProviderName()),
        )->getKey();

        if (! is_string($clientId)) {
            throw new RuntimeException('Passport did not assign the disposable client a string id.');
        }

        // Recorded before the commit: a lost connection can hide a commit that landed.
        $this->clientId = $clientId;

        $token = $user->createToken(self::NAME);

        // Passport mints from the newest eligible client, which a parallel run may have created.
        if ($token->getToken()?->getAttribute('client_id') !== $clientId) {
            throw new RuntimeException('Passport minted the disposable token from another personal access client.');
        }

        return $token->accessToken;
    }

    private function createUser(): User
    {
        $suffix = Str::uuid7()->toString();

        $merchant = Merchant::query()->create([
            'slug' => "disposable-{$suffix}",
            'name' => 'Disposable merchant',
        ]);

        $user = new User([
            'name' => 'Disposable merchant user',
            'email' => "disposable-{$suffix}@ledgerflow.invalid",
            'password' => Str::random(64),
        ]);
        $user->merchant()->associate($merchant);
        $user->save();

        return $user;
    }

    /**
     * The trace arguments of any failure here can carry a plaintext credential, so none of it leaves.
     *
     * @template T
     *
     * @param  Closure(): T  $create
     * @return T
     */
    private function withoutCredentials(Closure $create): mixed
    {
        try {
            return $create();
        } catch (QueryException $exception) {
            throw $exception; // issue() reduces it to its SQLSTATE.
        } catch (Throwable) {
            throw new RuntimeException('Creating the disposable identity failed outside the database.');
        }
    }

    private function refuseAnotherPassportConnection(ConnectionInterface $connection): void
    {
        if (Passport::client()->getConnection() !== $connection || Passport::token()->getConnection() !== $connection) {
            throw new RuntimeException('Passport clients and access tokens must use the default database connection.');
        }
    }
}
