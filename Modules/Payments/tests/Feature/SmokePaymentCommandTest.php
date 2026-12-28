<?php

declare(strict_types=1);

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\Request;
use Illuminate\Log\Events\MessageLogged;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Illuminate\Support\Str;
use Modules\Merchant\Application\Identity\DisposableMerchantAccess;
use Modules\Merchant\Application\Identity\NoAuthenticatedMerchantUser;
use Modules\Payments\Http\Requests\PaymentIntentHeaders;
use Modules\Payments\Infrastructure\Console\SmokePaymentCommand;
use Symfony\Component\Console\Exception\RuntimeException as InvalidInvocation;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Console\Output\ConsoleOutputInterface;
use Symfony\Component\Console\Output\ConsoleSectionOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;

const SMOKE_URL = 'https://api.host-marker.test';
const SMOKE_BEARER = 'bearer-marker';
const SMOKE_PAYMENT_ID = '019bd0f6-3a8e-7c21-9d5a-2f4b6c8e0a13';
const SMOKE_OTHER_ID = '019bd0f6-3a8e-7c21-9d5a-2f4b6c8e0a14';

function enableSmoke(string $url = SMOKE_URL, bool $httpsRequired = true): void
{
    config(['payments.smoke' => ['enabled' => true, 'https_required' => $httpsRequired], 'app.url' => $url]);
}

/** Records the calls made on one instance; a container that handed out a second one would be visible here. */
function fakeSmokeAccess(?Closure $issue = null, ?Closure $revoke = null): object
{
    $access = new class($issue, $revoke) implements DisposableMerchantAccess
    {
        public int $issued = 0;

        public int $revoked = 0;

        public int $resolved = 0;

        public function __construct(private readonly ?Closure $issue, private readonly ?Closure $revoke) {}

        #[Override]
        public function issue(): string
        {
            $this->issued++;

            if ($this->issue instanceof Closure) {
                ($this->issue)();
            }

            return SMOKE_BEARER;
        }

        #[Override]
        public function revoke(): void
        {
            $this->revoked++;

            if ($this->revoke instanceof Closure) {
                ($this->revoke)();
            }
        }
    };

    app()->bind(DisposableMerchantAccess::class, function () use ($access): DisposableMerchantAccess {
        $access->resolved++;

        return $access;
    });

    return $access;
}

/** The clock moves only when the command waits, so no test spends real time. */
function bindSmokeCommand(?Closure $onWait = null, ?Closure $onClock = null): ArrayObject
{
    $waits = new ArrayObject;
    $nowNs = 0;

    app()->instance(SmokePaymentCommand::class, new SmokePaymentCommand(
        static fn (): DisposableMerchantAccess => resolve(DisposableMerchantAccess::class),
        resolve(HttpFactory::class),
        static function () use (&$nowNs, $onClock): int {
            if ($onClock instanceof Closure) {
                $onClock();
            }

            return $nowNs;
        },
        static function (int $seconds) use (&$nowNs, $waits, $onWait): void {
            $waits[] = $seconds;
            $nowNs += $seconds * 1_000_000_000;

            if ($onWait instanceof Closure) {
                $onWait();
            }
        },
    ));

    return $waits;
}

/** @return ArrayObject<int, array{request: Request, options: array<string, mixed>}> */
function fakeSmokeApi(?Closure $post = null, ?Closure $get = null): ArrayObject
{
    $sent = new ArrayObject;

    Http::fake(function (Request $request, array $options) use ($sent, $post, $get) {
        $sent[] = ['request' => $request, 'options' => $options];

        if ($request->method() === 'POST') {
            return $post instanceof Closure ? $post($request) : Http::response(['payment_id' => SMOKE_PAYMENT_ID, 'status' => 'initiated'], 202);
        }

        return $get instanceof Closure ? $get($request) : Http::response(projectedSmokePayment($sent), 200);
    });

    return $sent;
}

/** @return array<string, mixed> */
function projectedSmokePayment(ArrayObject $sent): array
{
    return ['payment_id' => SMOKE_PAYMENT_ID, ...$sent[0]['request']->data(), 'status' => 'initiated'];
}

function pendingSmokePayment(): mixed
{
    return Http::response(['payment_id' => SMOKE_PAYMENT_ID, 'status' => 'projection_pending'], 202);
}

/** @return list<string> */
function smokeMethods(ArrayObject $sent): array
{
    return array_map(fn (array $exchange): string => $exchange['request']->method(), array_values($sent->getArrayCopy()));
}

/** @return array{0: int, 1: list<string>} */
function runSmoke(string $command = 'payments:smoke', BufferedOutput $output = new BufferedOutput): array
{
    $exit = Artisan::call($command, [], $output);

    return [$exit, explode("\n", rtrim($output->fetch(), "\n"))];
}

/** @return array<string, int> */
function smokeRowCounts(): array
{
    $counts = [];

    foreach (['merchants', 'users', 'oauth_clients', 'oauth_access_tokens', 'payment_idempotency_receipts', 'stored_events', 'payment_outbox', 'payment_details'] as $table) {
        $counts[$table] = DB::table($table)->count();
    }

    return $counts;
}

/**
 * A separate process, so the suite environment stays untouched and no local environment file is read.
 *
 * @param  array<string, string|false>  $variables  false unsets the variable
 * @return array<string, mixed>
 */
function smokeConfigUnder(array $variables): array
{
    $process = new Process(
        [PHP_BINARY, '-r', 'require "vendor/autoload.php"; echo json_encode((require "config/payments.php")["smoke"]);'],
        base_path(),
        $variables,
    );

    return json_decode($process->mustRun()->getOutput(), true, flags: JSON_THROW_ON_ERROR);
}

it('refuses while disabled, before any write or request', function (string $environment): void {
    app()->detectEnvironment(fn (): string => $environment);
    config(['app.url' => SMOKE_URL]);
    Http::fake();
    $before = smokeRowCounts();

    [$exit, $lines] = runSmoke();

    expect($exit)->toBe(1)
        ->and($lines)->toBe(['CHECK smoke-config FAIL RuntimeException'])
        ->and(smokeRowCounts())->toBe($before);

    Http::assertNothingSent();
})->with(['local', 'testing', 'production']);

it('requires HTTPS unless the environment is local, and stays off by default', function (): void {
    $production = smokeConfigUnder(['APP_ENV' => 'production', 'PAYMENTS_SMOKE_ENABLED' => false]);
    $unset = smokeConfigUnder(['APP_ENV' => false, 'PAYMENTS_SMOKE_ENABLED' => false]);
    $local = smokeConfigUnder(['APP_ENV' => 'local', 'PAYMENTS_SMOKE_ENABLED' => false]);

    expect($production)->toBe(['enabled' => false, 'https_required' => true])
        ->and($unset)->toBe(['enabled' => false, 'https_required' => true])
        ->and($local)->toBe(['enabled' => false, 'https_required' => false]);
});

it('enables only on an explicit true', function (string $value, bool $enabled): void {
    expect(smokeConfigUnder(['PAYMENTS_SMOKE_ENABLED' => $value])['enabled'])->toBe($enabled);
})->with([['true', true], ['false', false], ['', false], ['off', false], ['0', false]]);

it('refuses an application URL that is not HTTPS when HTTPS is required', function (string $url): void {
    enableSmoke($url);
    $access = fakeSmokeAccess();
    Http::fake();
    $before = smokeRowCounts();

    [$exit, $lines] = runSmoke();

    expect($exit)->toBe(1)
        ->and($lines)->toBe(['CHECK smoke-config FAIL RuntimeException'])
        ->and($access->resolved)->toBe(0)
        ->and(smokeRowCounts())->toBe($before);

    Http::assertNothingSent();
})->with(['http://api.host-marker.test', 'ftp://api.host-marker.test', 'api.host-marker.test', 'https://', '']);

it('refuses an application URL whose query or fragment would swallow the API path', function (string $url, bool $httpsRequired): void {
    enableSmoke($url, $httpsRequired);
    $access = fakeSmokeAccess();
    bindSmokeCommand();
    $sent = fakeSmokeApi();

    [$exit, $lines] = runSmoke();

    expect($exit)->toBe(1)
        ->and($lines)->toBe(['CHECK smoke-config FAIL RuntimeException'])
        ->and($access->resolved)->toBe(0)
        ->and($sent)->toHaveCount(0);
})->with([
    'query' => ['https://api.host-marker.test/other?to=', true],
    'empty query' => ['https://api.host-marker.test?', true],
    'fragment' => ['https://api.host-marker.test/other#part', true],
    'empty fragment' => ['https://api.host-marker.test#', true],
    'local query' => ['http://api.host-marker.test?to=', false],
]);

it('allows plain HTTP when HTTPS is not required', function (): void {
    enableSmoke('http://api.host-marker.test/', httpsRequired: false);
    fakeSmokeAccess();
    bindSmokeCommand();
    $sent = fakeSmokeApi();

    [$exit] = runSmoke();

    expect($exit)->toBe(0)
        ->and($sent[0]['request']->url())->toBe('http://api.host-marker.test/api/payments');
});

it('reports a dependency that cannot be resolved without attempting a revocation', function (): void {
    enableSmoke();
    app()->bind(DisposableMerchantAccess::class, fn () => throw new LogicException('message-marker'));
    Http::fake();

    [$exit, $lines] = runSmoke();

    expect($exit)->toBe(1)
        ->and($lines)->toBe(['CHECK smoke-config PASS', 'CHECK smoke-identity FAIL LogicException']);

    Http::assertNothingSent();
});

it('passes every check for one payment that is accepted and projected', function (): void {
    enableSmoke();
    $access = fakeSmokeAccess();
    $waits = bindSmokeCommand();
    $gets = 0;
    $sent = null;
    $sent = fakeSmokeApi(get: function () use (&$sent, &$gets) {
        return ++$gets < 3 ? pendingSmokePayment() : Http::response(projectedSmokePayment($sent), 200);
    });

    [$exit, $lines] = runSmoke();

    expect($exit)->toBe(0)
        ->and($lines)->toBe([
            'CHECK smoke-config PASS',
            'CHECK smoke-identity PASS',
            '202',
            'CHECK smoke-payment PASS',
            '202',
            '202',
            '200',
            'CHECK smoke-projection PASS',
            'CHECK smoke-revocation PASS',
        ])
        ->and(smokeMethods($sent))->toBe(['POST', 'GET', 'GET', 'GET'])
        ->and($waits->getArrayCopy())->toBe([1, 1])
        ->and([$access->resolved, $access->issued, $access->revoked])->toBe([1, 1, 1]);
});

it('waits one second between queries when resolved from the container', function (): void {
    Sleep::fake();
    enableSmoke();
    fakeSmokeAccess();
    $gets = 0;
    $sent = null;
    $sent = fakeSmokeApi(get: function () use (&$sent, &$gets) {
        return ++$gets === 1 ? pendingSmokePayment() : Http::response(projectedSmokePayment($sent), 200);
    });

    expect(runSmoke()[0])->toBe(0);

    Sleep::assertSequence([Sleep::for(1)->second()]);
});

it('sends one authenticated intent that expires 20 seconds ahead', function (): void {
    $this->travelTo('2026-12-27T10:00:00.123Z');
    enableSmoke();
    fakeSmokeAccess();
    bindSmokeCommand();
    $sent = fakeSmokeApi();

    runSmoke();
    runSmoke();

    [$first, , $second] = array_column($sent->getArrayCopy(), 'request');

    foreach ([$first, $second] as $request) {
        $amount = $request->data()['amount_minor'];

        expect($request->url())->toBe(SMOKE_URL.'/api/payments')
            ->and($request->header('Authorization'))->toBe(['Bearer '.SMOKE_BEARER])
            ->and($request->header('Content-Type'))->toBe(['application/json'])
            ->and($amount)->toBeInt()->toBeGreaterThan(0)
            ->and($request->body())->toBe('{"amount_minor":'.$amount.',"currency":"USD"}')
            ->and($request->header('Idempotency-Key'))->toHaveCount(1)
            ->and(PaymentIntentHeaders::intentId($request->header(PaymentIntentHeaders::INTENT_ID)))->not->toBeNull()
            ->and($request->header(PaymentIntentHeaders::EXPIRES_AT))->toBe(['2026-12-27T10:00:20.123Z']);
    }

    expect(array_unique([
        ...$first->header('Idempotency-Key'),
        ...$second->header('Idempotency-Key'),
        ...$first->header(PaymentIntentHeaders::INTENT_ID),
        ...$second->header(PaymentIntentHeaders::INTENT_ID),
    ]))->toHaveCount(4);
});

it('verifies TLS, follows no redirect and bounds every request', function (): void {
    enableSmoke();
    fakeSmokeAccess();
    bindSmokeCommand();
    $sent = fakeSmokeApi();

    runSmoke();

    expect($sent)->toHaveCount(2);

    foreach ($sent as $exchange) {
        expect($exchange['options']['verify'])->toBeTrue()
            ->and($exchange['options']['allow_redirects'])->toBeFalse()
            ->and($exchange['options']['timeout'])->toBe(10)
            ->and($exchange['request']->header('Authorization'))->toBe(['Bearer '.SMOKE_BEARER]);
    }
});

it('fails the payment check on any other answer, without a retry or a query', function (Closure $post, array $expected): void {
    enableSmoke();
    $access = fakeSmokeAccess();
    bindSmokeCommand();
    $sent = fakeSmokeApi(post: $post);

    [$exit, $lines] = runSmoke();

    expect($exit)->toBe(1)
        ->and($lines)->toBe(['CHECK smoke-config PASS', 'CHECK smoke-identity PASS', ...$expected, 'CHECK smoke-revocation PASS'])
        ->and(smokeMethods($sent))->toBe(['POST'])
        ->and($access->revoked)->toBe(1);
})->with([
    '200' => [fn () => Http::response(['payment_id' => SMOKE_PAYMENT_ID], 200), ['200', 'CHECK smoke-payment FAIL RuntimeException']],
    '201' => [fn () => Http::response(['payment_id' => SMOKE_PAYMENT_ID], 201), ['201', 'CHECK smoke-payment FAIL RuntimeException']],
    '302' => [fn () => Http::response('', 302, ['Location' => 'https://elsewhere.test']), ['302', 'CHECK smoke-payment FAIL RuntimeException']],
    '409' => [fn () => Http::response([], 409), ['409', 'CHECK smoke-payment FAIL RuntimeException']],
    '503' => [fn () => Http::response([], 503, ['Retry-After' => '1']), ['503', 'CHECK smoke-payment FAIL RuntimeException']],
    'connection or TLS error' => [fn () => throw new ConnectionException('cURL error 60'), ['CHECK smoke-payment FAIL '.ConnectionException::class]],
    'missing id' => [fn () => Http::response(['status' => 'initiated'], 202), ['202', 'CHECK smoke-payment FAIL RuntimeException']],
    'uppercase id' => [fn () => Http::response(['payment_id' => strtoupper(SMOKE_PAYMENT_ID)], 202), ['202', 'CHECK smoke-payment FAIL RuntimeException']],
    'id with a path' => [fn () => Http::response(['payment_id' => SMOKE_PAYMENT_ID.'/../x'], 202), ['202', 'CHECK smoke-payment FAIL RuntimeException']],
    'id of another type' => [fn () => Http::response(['payment_id' => [SMOKE_PAYMENT_ID]], 202), ['202', 'CHECK smoke-payment FAIL RuntimeException']],
    'malformed body' => [fn () => Http::response('{"payment_id":', 202), ['202', 'CHECK smoke-payment FAIL RuntimeException']],
]);

it('builds the query from APP_URL and the body, never from the Location header', function (): void {
    enableSmoke();
    fakeSmokeAccess();
    bindSmokeCommand();
    $sent = fakeSmokeApi(post: fn () => Http::response(
        ['payment_id' => SMOKE_PAYMENT_ID],
        202,
        ['Location' => 'https://elsewhere.test/api/payments/'.SMOKE_OTHER_ID],
    ));

    runSmoke();

    expect($sent[1]['request']->url())->toBe(SMOKE_URL.'/api/payments/'.SMOKE_PAYMENT_ID);
});

it('fails the projection check on any answer that does not match the payment', function (Closure $get, array $expected): void {
    enableSmoke();
    $access = fakeSmokeAccess();
    bindSmokeCommand();
    $sent = null;
    $sent = fakeSmokeApi(get: function () use (&$sent, $get) {
        return $get(projectedSmokePayment($sent));
    });

    [$exit, $lines] = runSmoke();

    expect($exit)->toBe(1)
        ->and(array_slice($lines, 4))->toBe([...$expected, 'CHECK smoke-revocation PASS'])
        ->and(smokeMethods($sent))->toBe(['POST', 'GET'])
        ->and($access->revoked)->toBe(1);
})->with([
    'pending for another id' => [fn () => Http::response(['payment_id' => SMOKE_OTHER_ID, 'status' => 'projection_pending'], 202), ['202', 'CHECK smoke-projection FAIL RuntimeException']],
    'another pending status' => [fn () => Http::response(['payment_id' => SMOKE_PAYMENT_ID, 'status' => 'initiated'], 202), ['202', 'CHECK smoke-projection FAIL RuntimeException']],
    'malformed pending body' => [fn () => Http::response('{', 202), ['202', 'CHECK smoke-projection FAIL RuntimeException']],
    '404' => [fn () => Http::response([], 404), ['404', 'CHECK smoke-projection FAIL RuntimeException']],
    '503' => [fn () => Http::response([], 503), ['503', 'CHECK smoke-projection FAIL RuntimeException']],
    'connection or TLS error' => [fn () => throw new ConnectionException('cURL error 60'), ['CHECK smoke-projection FAIL '.ConnectionException::class]],
    'another id' => [fn (array $body) => Http::response([...$body, 'payment_id' => SMOKE_OTHER_ID], 200), ['200', 'CHECK smoke-projection FAIL RuntimeException']],
    'another amount' => [fn (array $body) => Http::response([...$body, 'amount_minor' => $body['amount_minor'] + 1], 200), ['200', 'CHECK smoke-projection FAIL RuntimeException']],
    'amount as a string' => [fn (array $body) => Http::response([...$body, 'amount_minor' => (string) $body['amount_minor']], 200), ['200', 'CHECK smoke-projection FAIL RuntimeException']],
    'another currency' => [fn (array $body) => Http::response([...$body, 'currency' => 'EUR'], 200), ['200', 'CHECK smoke-projection FAIL RuntimeException']],
]);

it('stops polling once 60 seconds have elapsed', function (): void {
    enableSmoke();
    $access = fakeSmokeAccess();
    $waits = bindSmokeCommand();
    $sent = fakeSmokeApi(get: fn () => pendingSmokePayment());

    [$exit, $lines] = runSmoke();

    // Queries start at 0 through 59 seconds; the one due at 60 does not.
    expect($exit)->toBe(1)
        ->and(array_count_values(smokeMethods($sent)))->toBe(['POST' => 1, 'GET' => 60])
        ->and($waits->getArrayCopy())->toBe(array_fill(0, 60, 1))
        ->and(array_slice($lines, -2))->toBe(['CHECK smoke-projection FAIL RuntimeException', 'CHECK smoke-revocation PASS'])
        ->and($access->revoked)->toBe(1);
});

it('revokes on the same instance when issuing throws', function (): void {
    enableSmoke();
    $access = fakeSmokeAccess(issue: fn () => throw new RuntimeException('message-marker'));
    Http::fake();

    [$exit, $lines] = runSmoke();

    expect($exit)->toBe(1)
        ->and($lines)->toBe([
            'CHECK smoke-config PASS',
            'CHECK smoke-identity FAIL RuntimeException',
            'CHECK smoke-revocation PASS',
        ])
        ->and([$access->resolved, $access->issued, $access->revoked])->toBe([1, 1, 1]);

    Http::assertNothingSent();
});

it('leaves no live credential behind, so a second run succeeds', function (?Closure $post, int $firstExit): void {
    enableSmoke();
    bindSmokeCommand();
    $fail = true;
    $sent = null;
    $sent = fakeSmokeApi(
        post: function () use (&$fail, $post) {
            return $fail && $post instanceof Closure ? $post() : Http::response(['payment_id' => SMOKE_PAYMENT_ID], 202);
        },
    );

    expect(runSmoke()[0])->toBe($firstExit);

    $fail = false;

    expect(runSmoke()[0])->toBe(0)
        ->and(DB::table('oauth_clients')->pluck('revoked')->all())->toBe([true, true])
        ->and(DB::table('oauth_access_tokens')->pluck('revoked')->all())->toBe([true, true]);
})->with([
    'after success' => [null, 0],
    'after a rejected payment' => [fn () => Http::response([], 503), 1],
    'after a connection error' => [fn () => throw new ConnectionException('refused'), 1],
]);

it('fails the run when revocation fails, even after a projected payment', function (): void {
    enableSmoke();
    fakeSmokeAccess(revoke: fn () => throw new LogicException('message-marker'));
    bindSmokeCommand();
    fakeSmokeApi();

    [$exit, $lines] = runSmoke();

    expect($exit)->toBe(1)
        ->and(array_slice($lines, -2))->toBe(['CHECK smoke-projection PASS', 'CHECK smoke-revocation FAIL LogicException']);
});

it('subscribes to the three stop signals and never exits from the handler', function (): void {
    bindSmokeCommand();
    $command = resolve(SmokePaymentCommand::class);

    expect($command->getSubscribedSignals())->toBe([SIGTERM, SIGQUIT, SIGINT])
        ->and($command->handleSignal(SIGTERM))->toBeFalse();
});

it('sends nothing more after a signal and still revokes', function (string $moment, array $methods, array $lastLines): void {
    enableSmoke();
    $signalAt = fn (string $here): Closure => function () use ($here, $moment): void {
        if ($here === $moment) {
            resolve(SmokePaymentCommand::class)->handleSignal(SIGTERM);
        }
    };
    $access = fakeSmokeAccess($signalAt('issue'), $signalAt('revoke'));
    bindSmokeCommand($signalAt('wait'));
    $sent = null;
    $sent = fakeSmokeApi(
        post: function () use ($signalAt) {
            $signalAt('post')();

            return Http::response(['payment_id' => SMOKE_PAYMENT_ID], 202);
        },
        get: function () use ($signalAt, $moment, &$sent) {
            $signalAt('get')();

            return $moment === 'wait' ? pendingSmokePayment() : Http::response(projectedSmokePayment($sent), 200);
        },
    );

    [$exit, $lines] = runSmoke();

    expect($exit)->toBe(1)
        ->and(smokeMethods($sent))->toBe($methods)
        ->and(array_slice($lines, -2))->toBe($lastLines)
        ->and(array_filter($lines, fn (string $line): bool => str_contains($line, ' FAIL ')))->toHaveCount(1)
        ->and($access->revoked)->toBe(1);
})->with([
    'after issuing' => ['issue', [], ['CHECK smoke-identity FAIL RuntimeException', 'CHECK smoke-revocation PASS']],
    'during POST' => ['post', ['POST'], ['CHECK smoke-payment FAIL RuntimeException', 'CHECK smoke-revocation PASS']],
    'during GET' => ['get', ['POST', 'GET'], ['CHECK smoke-projection FAIL RuntimeException', 'CHECK smoke-revocation PASS']],
    'during a wait' => ['wait', ['POST', 'GET'], ['CHECK smoke-projection FAIL RuntimeException', 'CHECK smoke-revocation PASS']],
    'during revocation' => ['revoke', ['POST', 'GET'], ['CHECK smoke-projection PASS', 'CHECK smoke-revocation FAIL RuntimeException']],
]);

it('starts no request when a signal arrives between a check and the next dispatch', function (?string $line, ?int $clockRead, ?int $preparation, array $methods, string $failed): void {
    enableSmoke();
    $access = fakeSmokeAccess();
    $stop = fn (): bool => resolve(SmokePaymentCommand::class)->handleSignal(SIGTERM);
    $reads = 0;
    bindSmokeCommand(onClock: function () use (&$reads, $clockRead, $stop): void {
        if (++$reads === $clockRead) {
            $stop();
        }
    });
    $sent = fakeSmokeApi(get: fn () => pendingSmokePayment());
    $prepared = 0;
    // The factory evaluates these options while it builds the client of each request.
    Http::globalOptions(function () use (&$prepared, $preparation, $stop): array {
        if (++$prepared === $preparation) {
            $stop();
        }

        return [];
    });
    $output = new class($line, $stop) extends BufferedOutput
    {
        public function __construct(private readonly ?string $line, private readonly Closure $stop)
        {
            parent::__construct();
        }

        #[Override]
        protected function doWrite(string $message, bool $newline): void
        {
            parent::doWrite($message, $newline);

            if ($message === $this->line) {
                ($this->stop)();
            }
        }
    };

    [$exit, $lines] = runSmoke(output: $output);

    expect($exit)->toBe(1)
        ->and(smokeMethods($sent))->toBe($methods)
        ->and(array_values(array_filter($lines, fn (string $line): bool => str_contains($line, ' FAIL '))))->toBe([$failed])
        ->and(array_last($lines))->toBe('CHECK smoke-revocation PASS')
        ->and($access->revoked)->toBe(1);
})->with([
    'after the identity PASS' => ['CHECK smoke-identity PASS', null, null, [], 'CHECK smoke-payment FAIL RuntimeException'],
    'after the payment PASS' => ['CHECK smoke-payment PASS', null, null, ['POST'], 'CHECK smoke-projection FAIL RuntimeException'],
    // Read 1 starts the budget; each later read guards one query.
    'before the first query' => [null, 2, null, ['POST'], 'CHECK smoke-projection FAIL RuntimeException'],
    'before the second query' => [null, 3, null, ['POST', 'GET'], 'CHECK smoke-projection FAIL RuntimeException'],
    'while preparing the POST' => [null, null, 1, [], 'CHECK smoke-payment FAIL RuntimeException'],
    'while preparing the first query' => [null, null, 2, ['POST'], 'CHECK smoke-projection FAIL RuntimeException'],
    'while preparing the second query' => [null, null, 3, ['POST', 'GET'], 'CHECK smoke-projection FAIL RuntimeException'],
]);

it('survives a real signal delivered to the process', function (int $signal): void {
    enableSmoke();
    $access = fakeSmokeAccess();
    bindSmokeCommand(fn () => posix_kill(posix_getpid(), $signal));
    $sent = fakeSmokeApi(get: fn () => pendingSmokePayment());

    // Symfony also calls the previous handler, and PHPUnit's own SIGINT handler would end the suite with exit 0.
    $runnerHandler = pcntl_signal_get_handler($signal);
    pcntl_signal($signal, SIG_DFL);

    try {
        [$exit, $lines] = runSmoke();
    } finally {
        pcntl_signal($signal, $runnerHandler);
    }

    expect($exit)->toBe(1)
        ->and(smokeMethods($sent))->toBe(['POST', 'GET'])
        ->and(array_slice($lines, -2))->toBe(['CHECK smoke-projection FAIL RuntimeException', 'CHECK smoke-revocation PASS'])
        ->and($access->revoked)->toBe(1);
})->with(['SIGTERM' => [SIGTERM], 'SIGQUIT' => [SIGQUIT], 'SIGINT' => [SIGINT]]);

it('reports RuntimeException for a class name the launcher would not accept', function (Closure $issue): void {
    enableSmoke();
    fakeSmokeAccess(issue: $issue);

    expect(runSmoke()[1][1])->toBe('CHECK smoke-identity FAIL RuntimeException');
})->with([
    'an anonymous class' => [fn () => throw new class('message-marker') extends Exception {}],
    'a name without the suffix' => [fn () => throw NoAuthenticatedMerchantUser::forGuard('api')],
]);

it('answers an invalid invocation with one line and no argument text', function (): void {
    [$exit, $lines] = runSmoke('payments:smoke --argument-marker');

    expect($exit)->toBe(1)
        ->and($lines)->toBe(['CHECK smoke-config FAIL '.InvalidInvocation::class]);
});

it('leaks no secret into stdout, stderr or the logs', function (?Closure $issue, ?Closure $post, ?Closure $get, ?Closure $revoke): void {
    enableSmoke();
    fakeSmokeAccess($issue, $revoke);
    bindSmokeCommand();
    $sent = fakeSmokeApi($post, $get);
    $logged = new ArrayObject;
    Event::listen(MessageLogged::class, function (MessageLogged $record) use ($logged): void {
        $logged[] = $record->message;
    });
    $output = new class extends BufferedOutput implements ConsoleOutputInterface
    {
        public BufferedOutput $stderr;

        public function __construct()
        {
            parent::__construct();
            $this->stderr = new BufferedOutput;
        }

        #[Override]
        public function getErrorOutput(): OutputInterface
        {
            return $this->stderr;
        }

        #[Override]
        public function setErrorOutput(OutputInterface $error): void {}

        #[Override]
        public function section(): ConsoleSectionOutput
        {
            throw new LogicException('The command uses no output section.');
        }
    };

    [$exit, $lines] = runSmoke(output: $output);
    $stderr = $output->stderr->fetch();

    expect($exit)->toBe(1)
        ->and($logged)->toHaveCount(0);

    foreach ($lines as $line) {
        expect($line)->toMatch('/\A(?:\d{3}|CHECK smoke-(?:config|identity|payment|projection|revocation) (?:PASS|FAIL [A-Za-z_\\\\][A-Za-z0-9_\\\\]*(?:Exception|Error)))\z/');
    }

    $keys = array_merge(...array_map(
        fn (array $exchange): array => $exchange['request']->header('Idempotency-Key'),
        array_values($sent->getArrayCopy()),
    ), ...[[]]);

    $secrets = ['marker', SMOKE_PAYMENT_ID, ...$keys];

    expect(Str::contains(implode("\n", $lines), $secrets))->toBeFalse('stdout carries a secret')
        ->and(Str::contains($stderr, $secrets))->toBeFalse('stderr carries a secret')
        ->and($stderr)->toBe('');
})->with([
    'issuing' => [fn () => throw new RuntimeException('email-marker@x.invalid password-marker'), null, null, null],
    'POST transport' => [null, fn () => throw new ConnectionException('message-marker for '.SMOKE_URL), null, null],
    'POST body' => [null, fn () => Http::response(['detail' => 'body-marker'], 500), null, null],
    'GET transport' => [null, null, fn () => throw new ConnectionException('message-marker for '.SMOKE_URL), null],
    'GET body' => [null, null, fn () => Http::response(['detail' => 'body-marker'], 500), null],
    'revocation' => [null, null, null, fn () => throw new RuntimeException('message-marker')],
]);
