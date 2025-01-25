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

namespace App\Modules\SalesFlow\Cart\Listeners;

use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Cart\Events\CartPaid;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\SalesFlow\Payment\Services\CartStatusManager;

class UpdateCartToPaid
{
    /**
     * @throws CartException
     */
    public function handle(PaymentPaid $event): void
    {
        $cart = $event->payment->cart;
        if ($cart->status->isPaid()) {
            return;
        }

        (new CartStatusManager($cart))->paid();
        $cart->type       = CartType::INVOICE;
        $cart->expires_at = null;
        $cart->save();

        event(
            new CartPaid(
                cart: $cart,
                user: $event->user,
                payment: $event->payment
            )
        );
    }
}
