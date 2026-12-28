<?php

declare(strict_types=1);

use Faker\Generator;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Hashing\HashManager;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\PersonalAccessTokenFactory;
use Modules\Merchant\Application\Identity\DisposableMerchantAccess;
use Modules\Merchant\Application\Identity\MerchantContext;
use Modules\Merchant\Infrastructure\Persistence\Eloquent\OAuthClient;
use Modules\Merchant\Infrastructure\Persistence\Eloquent\User;

/** Resolves the bearer through the real api guard, as a request carrying it would. */
function disposableBearerUser(string $bearer): ?User
{
    $request = Request::create('/', 'GET');
    $request->headers->set('Authorization', 'Bearer '.$bearer);
    app()->instance('request', $request);
    Auth::forgetGuards();

    $user = Auth::guard('api')->user();

    return $user instanceof User ? $user : null;
}

/** @return array<string, int> */
function disposableIdentityCounts(): array
{
    return [
        'merchants' => DB::table('merchants')->count(),
        'users' => DB::table('users')->count(),
        'oauth_clients' => DB::table('oauth_clients')->count(),
        'oauth_access_tokens' => DB::table('oauth_access_tokens')->count(),
    ];
}

/** @return array{token: bool, client: bool} */
function disposableRevokedFlags(int $userId): array
{
    $token = DB::table('oauth_access_tokens')->where('user_id', $userId)->sole();

    return [
        'token' => (bool) $token->revoked,
        'client' => (bool) DB::table('oauth_clients')->where('id', $token->client_id)->sole()->revoked,
    ];
}

function competingPersonalAccessClient(Carbon $createdAt): string
{
    $client = resolve(ClientRepository::class)->createPersonalAccessGrantClient('competing', 'users');
    $client->forceFill(['created_at' => $createdAt])->save();

    return (string) $client->getKey();
}

/** Everything a caller could read from the exception, its trace arguments and its previous exceptions. */
function disposableExceptionExposure(?Throwable $thrown): string
{
    $exposed = '';

    for ($exception = $thrown; $exception !== null; $exception = $exception->getPrevious()) {
        $exposed .= $exception->getMessage();
        $trace = $exception->getTrace();
        array_walk_recursive($trace, function (mixed $value) use (&$exposed): void {
            $exposed .= is_string($value) ? '|'.$value : '';
        });
    }

    return $exposed;
}

/** Records every plaintext handed to the hasher: the user password and the Passport client secret. */
function recordHashedPlaintexts(): HashManager
{
    $hasher = new class(app()) extends HashManager
    {
        /** @var list<string> */
        public array $plaintexts = [];

        #[Override]
        public function make(#[SensitiveParameter] $value, array $options = [])
        {
            $this->plaintexts[] = $value;

            return parent::make($value, $options);
        }
    };

    Hash::swap($hasher);

    return $hasher;
}

it('issues a bearer that authenticates a new merchant user on the api guard', function (): void {
    $before = disposableIdentityCounts();

    $user = disposableBearerUser(resolve(DisposableMerchantAccess::class)->issue());

    expect($user)->not->toBeNull()
        ->and($user?->getKey())->toBe(DB::table('users')->sole()->id)
        ->and(resolve(MerchantContext::class)->currentMerchantId())->toBe(DB::table('merchants')->sole()->id)
        ->and(disposableIdentityCounts())->toBe(array_map(fn (int $count): int => $count + 1, $before));
});

it('issues in the production environment without a factory or Faker', function (): void {
    app()->detectEnvironment(fn (): string => 'production');
    app()->bind(Generator::class, fn () => throw new RuntimeException('Faker is absent from the production image.'));

    expect(disposableBearerUser(resolve(DisposableMerchantAccess::class)->issue()))->not->toBeNull();
});

it('revokes both the token and its client', function (): void {
    $access = resolve(DisposableMerchantAccess::class);
    $userId = (int) disposableBearerUser($access->issue())?->getKey();

    expect(disposableRevokedFlags($userId))->toBe(['token' => false, 'client' => false]);

    $access->revoke();

    // Read from the rows: Passport memoises a client per process, so the guard could not show its revocation.
    expect(disposableRevokedFlags($userId))->toBe(['token' => true, 'client' => true]);
});

it('refuses and leaves nothing behind when Passport selects another client', function (): void {
    competingPersonalAccessClient(now()->addMinute());
    $before = disposableIdentityCounts();
    $access = resolve(DisposableMerchantAccess::class);

    expect(fn () => $access->issue())->toThrow(RuntimeException::class, 'another personal access client')
        ->and(disposableIdentityCounts())->toBe($before);
});

it('leaves nothing behind when minting fails, and revocation is then a no-op', function (): void {
    $before = disposableIdentityCounts();
    $seenWhileMinting = null;

    $factory = Mockery::mock(PersonalAccessTokenFactory::class);
    $factory->shouldReceive('make')->once()->andReturnUsing(function () use (&$seenWhileMinting): never {
        $seenWhileMinting = disposableIdentityCounts();

        throw new RuntimeException('injected while minting');
    });
    app()->instance(PersonalAccessTokenFactory::class, $factory);

    $access = resolve(DisposableMerchantAccess::class);

    expect(fn () => $access->issue())->toThrow(RuntimeException::class, 'injected while minting')
        ->and($seenWhileMinting)->toBe([
            'merchants' => $before['merchants'] + 1,
            'users' => $before['users'] + 1,
            'oauth_clients' => $before['oauth_clients'] + 1,
            'oauth_access_tokens' => $before['oauth_access_tokens'],
        ])
        ->and(disposableIdentityCounts())->toBe($before);

    $access->revoke();

    expect(disposableIdentityCounts())->toBe($before);
});

it('refuses before any write when Passport uses another connection', function (): void {
    config([
        'database.connections.pgsql_passport' => config('database.connections.pgsql'),
        'passport.connection' => 'pgsql_passport',
    ]);
    DB::purge('pgsql_passport');

    $before = disposableIdentityCounts();
    $transactions = 0;
    Event::listen(TransactionBeginning::class, function () use (&$transactions): void {
        $transactions++;
    });

    $access = resolve(DisposableMerchantAccess::class);

    expect(fn () => $access->issue())->toThrow(RuntimeException::class, 'default database connection');

    $access->revoke();

    expect($transactions)->toBe(0)
        ->and(disposableIdentityCounts())->toBe($before);

    DB::purge('pgsql_passport');
});

it('leaves another active client and its token alone', function (): void {
    $otherClientId = competingPersonalAccessClient(now()->subDay());
    $otherTokenId = Str::random(80);
    DB::table('oauth_access_tokens')->insert([
        'id' => $otherTokenId,
        'client_id' => $otherClientId,
        'revoked' => false,
        'expires_at' => now()->addHour(),
    ]);

    $access = resolve(DisposableMerchantAccess::class);
    $userId = (int) disposableBearerUser($access->issue())?->getKey();
    $access->revoke();

    expect(disposableRevokedFlags($userId))->toBe(['token' => true, 'client' => true])
        ->and((bool) DB::table('oauth_clients')->where('id', $otherClientId)->sole()->revoked)->toBeFalse()
        ->and((bool) DB::table('oauth_access_tokens')->where('id', $otherTokenId)->sole()->revoked)->toBeFalse();
});

it('reports a failure between the two updates and rolls both back', function (): void {
    $access = resolve(DisposableMerchantAccess::class);
    $userId = (int) disposableBearerUser($access->issue())?->getKey();
    $fail = true;

    DB::listen(function (QueryExecuted $query) use (&$fail): void {
        if ($fail && str_starts_with($query->sql, 'update "oauth_access_tokens"')) {
            throw new RuntimeException('injected after the token update');
        }
    });

    expect(fn () => $access->revoke())->toThrow(RuntimeException::class, 'injected after the token update')
        ->and(disposableRevokedFlags($userId))->toBe(['token' => false, 'client' => false]);

    $fail = false;
    $access->revoke();

    expect(disposableRevokedFlags($userId))->toBe(['token' => true, 'client' => true]);
});

it('supports a second run after the first one was revoked', function (): void {
    $access = resolve(DisposableMerchantAccess::class);

    $first = (int) disposableBearerUser($access->issue())?->getKey();
    $access->revoke();

    $second = (int) disposableBearerUser($access->issue())?->getKey();

    expect($second)->not->toBe($first)
        ->and(disposableRevokedFlags($second))->toBe(['token' => false, 'client' => false]);

    $access->revoke();

    expect(disposableRevokedFlags($second))->toBe(['token' => true, 'client' => true]);
});

it('refuses a second issue that would orphan the first client', function (): void {
    $access = resolve(DisposableMerchantAccess::class);
    $userId = (int) disposableBearerUser($access->issue())?->getKey();
    $before = disposableIdentityCounts();

    expect(fn () => $access->issue())->toThrow(LogicException::class)
        ->and(disposableIdentityCounts())->toBe($before);

    $access->revoke();

    expect(disposableRevokedFlags($userId))->toBe(['token' => true, 'client' => true]);
});

it('gives every run its own address and a random password stored only as a hash', function (): void {
    $hasher = recordHashedPlaintexts();
    $access = resolve(DisposableMerchantAccess::class);

    foreach ([1, 2] as $ignored) {
        $access->issue();
        $access->revoke();
    }

    $users = DB::table('users')->orderBy('id')->get();
    $passwords = $users->map(fn (object $user): ?string => collect($hasher->plaintexts)
        ->first(fn (string $plaintext): bool => Hash::check($plaintext, $user->password)));

    expect($users)->toHaveCount(2)
        ->and($users->pluck('email')->unique())->toHaveCount(2)
        ->and($users->every(fn (object $user): bool => str_ends_with($user->email, '.invalid')))->toBeTrue()
        ->and($users->every(fn (object $user): bool => Hash::isHashed($user->password)))->toBeTrue()
        ->and($passwords->filter()->unique())->toHaveCount(2)
        ->and($passwords->every(fn (?string $password): bool => strlen((string) $password) >= 40))->toBeTrue();
});

it('keeps the password and the client secret out of a failure', function (): void {
    $hasher = recordHashedPlaintexts();

    // A not-null violation on the client insert: its QueryException would carry the bound values.
    OAuthClient::creating(function (OAuthClient $client): void {
        $client->setAttribute('name', null);
    });

    $thrown = null;

    try {
        resolve(DisposableMerchantAccess::class)->issue();
    } catch (Throwable $exception) {
        $thrown = $exception;
    }

    expect($thrown)->not->toBeNull()
        ->and($hasher->plaintexts)->toHaveCount(2);

    $exposed = disposableExceptionExposure($thrown);

    expect($thrown?->getMessage())->toContain('23502')
        ->and(str_contains($exposed, '$2y$'))->toBeFalse()
        ->and(str_contains($exposed, '.invalid'))->toBeFalse();

    foreach ($hasher->plaintexts as $plaintext) {
        expect(str_contains($exposed, $plaintext))->toBeFalse();
    }
});

it('keeps both plaintext credentials out of a failure that is not from the database', function (int $failingHash): void {
    // PHP can be configured to drop trace arguments, which would make this test pass without proving anything.
    $ignoreArgs = ini_set('zend.exception_ignore_args', '0');
    $before = disposableIdentityCounts();

    $hasher = new class(app(), $failingHash) extends HashManager
    {
        public int $calls = 0;

        public ?Throwable $failure = null;

        public function __construct($container, private readonly int $failingHash)
        {
            parent::__construct($container);
        }

        #[Override]
        public function make(#[SensitiveParameter] $value, array $options = [])
        {
            if (++$this->calls === $this->failingHash) {
                throw $this->failure = new LogicException('hashing failed for '.$value);
            }

            return parent::make($value, $options);
        }
    };
    Hash::swap($hasher);
    Str::createRandomStringsUsing(fn (int $length): string => str_pad('plaintext-marker-', $length, 'x'));

    $access = resolve(DisposableMerchantAccess::class);
    $thrown = null;

    try {
        $access->issue();
    } catch (Throwable $exception) {
        $thrown = $exception;
    } finally {
        Str::createRandomStringsNormally();
        ini_set('zend.exception_ignore_args', (string) $ignoreArgs);
    }

    $access->revoke();

    // The control: the original failure does carry the credential among its trace arguments.
    expect(str_contains(disposableExceptionExposure($hasher->failure), '|plaintext-marker-'))->toBeTrue()
        ->and(str_contains(disposableExceptionExposure($thrown), 'plaintext-marker-'))->toBeFalse()
        ->and($thrown)->toBeInstanceOf(RuntimeException::class)
        ->and($hasher->calls)->toBe($failingHash)
        ->and($thrown?->getPrevious())->toBeNull()
        ->and(disposableIdentityCounts())->toBe($before);
})->with(['user password' => [1], 'client secret' => [2]]);
