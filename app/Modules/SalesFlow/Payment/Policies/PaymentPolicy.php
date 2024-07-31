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

namespace App\Modules\SalesFlow\Payment\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;

class PaymentPolicy extends Policy
{
    private const GATEWAY_MOST_BE_SNAPPAY = 'درگاه پرداخت شما حتما باید اسنپ باشد.';

    private const PAYMENT_IS_NOT_PAID = 'پرداخت مورد نظر پرداخت شده نمی باشد.';

    protected string $module = 'payment';

    public function cancelSnapPay(User $user, Payment $payment)
    {
        if (!$payment->gateway->isSnapPay()) {
            return AccessResponse::deny(self::GATEWAY_MOST_BE_SNAPPAY);
        }

        if (!$payment->status->isPaid()) {
            return AccessResponse::deny(self::PAYMENT_IS_NOT_PAID);
        }

        return $this->update($user, $payment);
    }

    public function cancelItemSnapPay(User $user, Payment $payment, CartItem $cartItem)
    {
        if (!$payment->gateway->isSnapPay()) {
            return AccessResponse::deny(self::GATEWAY_MOST_BE_SNAPPAY);
        }

        if (!$payment->status->isPaid()) {
            return AccessResponse::deny(self::PAYMENT_IS_NOT_PAID);
        }

        $paymentFound = $cartItem->cart->payments
            ->where('status', '=', PaymentStatus::PAID)
            ->first()
        ;
        if ($paymentFound?->id !== $payment->id) {
            return AccessResponse::deny('آیتم مورد نظر مربوط به پرداخت انتخاب شده نمی باشد.');
        }

        return $this->update($user, $payment);
    }
}
