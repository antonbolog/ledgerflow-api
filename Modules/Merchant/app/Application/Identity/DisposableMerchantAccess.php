<?php

declare(strict_types=1);

namespace Modules\Merchant\Application\Identity;

/** One instance owns one attempt at a time. */
interface DisposableMerchantAccess
{
    /**
     * Returns the only copy of the bearer. The access may already exist when this throws, so the caller
     * must call revoke() after every attempt.
     */
    public function issue(): string;

    /** Does nothing when the attempt left no access behind; may be repeated after a failure. */
    public function revoke(): void;
}
