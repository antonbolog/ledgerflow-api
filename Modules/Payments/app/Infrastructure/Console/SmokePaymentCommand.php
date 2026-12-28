<?php

declare(strict_types=1);

namespace Modules\Payments\Infrastructure\Console;

use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Console\Command;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Str;
use Modules\Merchant\Application\Identity\DisposableMerchantAccess;
use Modules\Payments\Http\Requests\PaymentIntentHeaders;
use Override;
use RuntimeException;
use SensitiveParameter;
use Symfony\Component\Console\Exception\ExceptionInterface;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Throwable;

// The check names and line format are read by the probe launcher in ledgerflow-infra.
// Exceptions carry hosts, bodies and addresses, so only their class is printed and none is reported.
final class SmokePaymentCommand extends Command
{
    protected $signature = 'payments:smoke';

    protected $description = 'Prove one disposable payment through the public API and its projection';

    private const string CONFIG = 'smoke-config';

    private const string IDENTITY = 'smoke-identity';

    private const string PAYMENT = 'smoke-payment';

    private const string PROJECTION = 'smoke-projection';

    private const string REVOCATION = 'smoke-revocation';

    private const int AMOUNT_MINOR = 100;

    private const string CURRENCY = 'USD';

    // Below the API's 32-second cap, which leaves room for a task clock ahead of PostgreSQL.
    private const int INTENT_TTL_SECONDS = 20;

    private const int REQUEST_TIMEOUT_SECONDS = 10;

    private const int POLL_INTERVAL_SECONDS = 1;

    private const int POLL_BUDGET_NS = 60_000_000_000;

    private bool $stopRequested = false;

    /**
     * @param  Closure(): DisposableMerchantAccess  $resolveAccess
     * @param  Closure(): int  $clock  monotonic nanoseconds
     * @param  Closure(int): void  $wait  seconds
     */
    public function __construct(
        private readonly Closure $resolveAccess,
        private readonly HttpFactory $http,
        private readonly Closure $clock,
        private readonly Closure $wait,
    ) {
        parent::__construct();
    }

    #[Override]
    public function run(InputInterface $input, OutputInterface $output): int
    {
        try {
            return parent::run($input, $output);
        } catch (ExceptionInterface $exception) {
            return $this->reportFailure(self::CONFIG, $exception);
        }
    }

    /** @return list<int> */
    #[Override]
    public function getSubscribedSignals(): array
    {
        return [SIGTERM, SIGQUIT, SIGINT];
    }

    #[Override]
    public function handleSignal(int $signal, int|false $previousExitCode = 0): false
    {
        $this->stopRequested = true;

        return false;
    }

    public function handle(): int
    {
        $check = self::CONFIG;

        try {
            $baseUrl = $this->baseUrl();
            $this->reportPass($check);

            $check = self::IDENTITY;
            $this->refuseIfStopped();
            $access = ($this->resolveAccess)();
        } catch (Throwable $exception) {
            return $this->reportFailure($check, $exception);
        }

        $proven = false;

        try {
            $proven = $this->provePayment($access, $baseUrl);
        } finally {
            // Also after a failed issue: its commit may have landed, and only this instance knows the client.
            $revoked = $this->revoke($access, $proven);
        }

        return $proven && $revoked ? self::SUCCESS : self::FAILURE;
    }

    private function provePayment(DisposableMerchantAccess $access, string $baseUrl): bool
    {
        $check = self::IDENTITY;

        try {
            $bearer = $access->issue();
            $this->refuseIfStopped();
            $this->reportPass($check);

            $check = self::PAYMENT;
            $paymentId = $this->submitPayment($baseUrl, $bearer);
            $this->reportPass($check);

            $check = self::PROJECTION;
            $this->awaitProjection($baseUrl, $bearer, $paymentId);
            $this->reportPass($check);

            return true;
        } catch (Throwable $exception) {
            $this->reportFailure($check, $exception);

            return false;
        }
    }

    private function revoke(DisposableMerchantAccess $access, bool $proven): bool
    {
        try {
            $access->revoke();

            // A stop that no earlier check reported must still leave a FAIL line that matches the exit code.
            if ($proven) {
                $this->refuseIfStopped();
            }

            $this->reportPass(self::REVOCATION);

            return true;
        } catch (Throwable $exception) {
            $this->reportFailure(self::REVOCATION, $exception);

            return false;
        }
    }

    private function baseUrl(): string
    {
        if (config('payments.smoke.enabled') !== true) {
            throw new RuntimeException('The payment smoke command is disabled.');
        }

        $url = config('app.url');
        $parts = is_string($url) ? parse_url($url) : false;
        $scheme = is_array($parts) ? strtolower($parts['scheme'] ?? '') : '';
        $allowed = config('payments.smoke.https_required') === false ? ['https', 'http'] : ['https'];

        if (! is_string($url) || ! is_array($parts) || ($parts['host'] ?? '') === '' || ! in_array($scheme, $allowed, true)) {
            throw new RuntimeException('APP_URL is not an acceptable API origin.');
        }

        // Either one would swallow the appended API path and send the bearer to another route.
        if (isset($parts['query']) || isset($parts['fragment'])) {
            throw new RuntimeException('APP_URL must not carry a query or a fragment.');
        }

        return rtrim($url, '/');
    }

    /** Never retried: a timeout can follow a committed payment. */
    private function submitPayment(string $baseUrl, #[SensitiveParameter] string $bearer): string
    {
        $request = $this->request($bearer)
            ->withHeaders([
                'Idempotency-Key' => Str::random(40),
                PaymentIntentHeaders::INTENT_ID => Str::uuid()->toString(),
                PaymentIntentHeaders::EXPIRES_AT => CarbonImmutable::now('UTC')
                    ->addSeconds(self::INTENT_TTL_SECONDS)
                    ->format('Y-m-d\TH:i:s.v\Z'),
            ]);

        $this->refuseIfStopped();
        $response = $request->post($baseUrl.'/api/payments', [
            'amount_minor' => self::AMOUNT_MINOR,
            'currency' => self::CURRENCY,
        ]);

        $this->observe($response);

        $paymentId = $response->status() === 202 ? $response->json('payment_id') : null;

        if (! is_string($paymentId) || ! Str::isUuid($paymentId) || strtolower($paymentId) !== $paymentId) {
            throw new RuntimeException('The payment was not accepted with a canonical id.');
        }

        return $paymentId;
    }

    private function awaitProjection(string $baseUrl, #[SensitiveParameter] string $bearer, string $paymentId): void
    {
        $startedAt = ($this->clock)();

        while (($this->clock)() - $startedAt < self::POLL_BUDGET_NS) {
            $request = $this->request($bearer);

            $this->refuseIfStopped();
            $response = $request->get($baseUrl.'/api/payments/'.$paymentId);
            $this->observe($response);

            if ($response->json('payment_id') !== $paymentId) {
                throw new RuntimeException('The query did not answer for the submitted payment.');
            }

            if ($response->status() === 200) {
                if ($response->json('amount_minor') !== self::AMOUNT_MINOR || $response->json('currency') !== self::CURRENCY) {
                    throw new RuntimeException('The projection differs from the submitted payment.');
                }

                return;
            }

            if ($response->status() !== 202 || $response->json('status') !== 'projection_pending') {
                throw new RuntimeException('The query answered neither projected nor pending.');
            }

            ($this->wait)(self::POLL_INTERVAL_SECONDS);
            $this->refuseIfStopped();
        }

        throw new RuntimeException('The payment was not projected in time.');
    }

    private function request(#[SensitiveParameter] string $bearer): PendingRequest
    {
        return $this->http
            ->withToken($bearer)
            ->acceptJson()
            ->withOptions(['verify' => true, 'allow_redirects' => false])
            ->timeout(self::REQUEST_TIMEOUT_SECONDS);
    }

    private function observe(Response $response): void
    {
        $this->line((string) $response->status());
        $this->refuseIfStopped();
    }

    private function refuseIfStopped(): void
    {
        if ($this->stopRequested) {
            throw new RuntimeException('The run was asked to stop.');
        }
    }

    private function reportPass(string $check): void
    {
        $this->line("CHECK {$check} PASS");
    }

    private function reportFailure(string $check, Throwable $exception): int
    {
        // An anonymous class name contains a file path, and the launcher rejects any other suffix.
        $class = preg_match('/\A[A-Za-z_][A-Za-z0-9_\\\\]*(?:Exception|Error)\z/', $exception::class) === 1
            ? $exception::class
            : RuntimeException::class;

        $this->line("CHECK {$check} FAIL {$class}");

        return self::FAILURE;
    }
}
