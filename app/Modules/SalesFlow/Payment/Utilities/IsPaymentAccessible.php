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

namespace App\Modules\SalesFlow\Payment\Utilities;

use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class IsPaymentAccessible
{
    public static function check(Payment $payment, PaymentStatus $status): bool
    {
        return $payment->cart?->user_id === Auth::user()->id
            && $payment->status         === $status
            && !Carbon::parse($payment->updated_at)
                ->addMinutes(config('payment.check_payment_accessible_in_minute'))
                ->isPast()
        ;
    }
}
