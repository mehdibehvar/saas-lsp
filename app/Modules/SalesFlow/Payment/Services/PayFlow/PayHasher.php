<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Payment\Services\PayFlow;

use App\Modules\SalesFlow\Payment\Entities\Payment;

class PayHasher
{
    public function makeHash(Payment $payment): string
    {
        return md5(
            $payment->id.
            $payment->cart->user_id.
            $payment->amount.
            config('payment.payment_salt')
        );
    }

    public function isHashValid(string $hash, Payment $payment): bool
    {
        return hash_equals($this->makeHash($payment), $hash);
    }
}
