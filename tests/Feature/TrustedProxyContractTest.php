<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;

const LOAD_BALANCER = '10.20.0.15';

beforeEach(function (): void {
    Route::get('/_proxy-probe', fn (Request $request): array => [
        'ip' => $request->ip(),
        'secure' => $request->isSecure(),
        'root' => $request->root(),
    ]);
});

// Trusted proxies are static on the request class and would leak into later tests.
afterEach(function (): void {
    Request::setTrustedProxies([], Request::HEADER_X_FORWARDED_AWS_ELB);
});

/** @param array<string, string> $headers */
function probeThroughProxy(string $remoteAddress, array $headers = []): TestResponse
{
    return test()->call('GET', 'http://api.ledgerflow.test/_proxy-probe', server: [
        'REMOTE_ADDR' => $remoteAddress,
        'HTTP_X_FORWARDED_FOR' => '203.0.113.7',
        'HTTP_X_FORWARDED_PROTO' => 'https',
        'HTTP_X_FORWARDED_PORT' => '443',
        ...$headers,
    ]);
}

it('trusts no proxy by default', function (): void {
    probeThroughProxy(LOAD_BALANCER)->assertExactJson([
        'ip' => LOAD_BALANCER,
        'secure' => false,
        'root' => 'http://api.ledgerflow.test',
    ]);
});

it('reads the client address and HTTPS from a trusted load balancer', function (): void {
    config(['trustedproxy.proxies' => '10.20.0.0/24, 10.20.1.0/24']);

    probeThroughProxy(LOAD_BALANCER)->assertExactJson([
        'ip' => '203.0.113.7',
        'secure' => true,
        'root' => 'https://api.ledgerflow.test',
    ]);
});

it('ignores forwarded headers from an address outside the trusted ranges', function (): void {
    config(['trustedproxy.proxies' => '10.20.0.0/24,10.20.1.0/24']);

    probeThroughProxy('10.20.10.8')->assertJson(['ip' => '10.20.10.8', 'secure' => false]);
});

it('takes the address the load balancer appended, not one the client supplied', function (): void {
    config(['trustedproxy.proxies' => '10.20.0.0/24']);

    probeThroughProxy(LOAD_BALANCER, ['HTTP_X_FORWARDED_FOR' => '198.51.100.1, 203.0.113.7'])
        ->assertJson(['ip' => '203.0.113.7']);
});

it('never takes the host or path prefix from a forwarded header', function (): void {
    config(['trustedproxy.proxies' => '10.20.0.0/24']);

    probeThroughProxy(LOAD_BALANCER, [
        'HTTP_X_FORWARDED_HOST' => 'attacker.example',
        'HTTP_X_FORWARDED_PREFIX' => '/attacker',
    ])->assertJson(['root' => 'https://api.ledgerflow.test']);
});
