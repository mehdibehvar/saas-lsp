<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Payment\Services\PayFlow;

use App\Modules\SalesFlow\Payment\Entities\Payment;

class PayHasher
{
    public function makeHash(Payment $payment): string
    {
        return md5(
            $payment->id .
            $payment->cart?->user_id .
            $payment->amount .
            config('payment.payment_salt')
        );
    }

    public function isHashValid(string $hash, Payment $payment): bool
    {
        return hash_equals($this->makeHash($payment), $hash);
    }
}
