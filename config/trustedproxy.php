<?php

declare(strict_types=1);

return [

    // Comma-separated proxy addresses or CIDR ranges, read by TrustProxies. Empty trusts no proxy.
    'proxies' => env('TRUSTED_PROXIES') ?: null,

];
