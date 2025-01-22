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

use App\Modules\SalesFlow\Payment\Events\PaymentFailed;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\SalesFlow\Payment\Services\CartStatusManager;

class UpdateCartToDraft
{
    /**
     * @throws CartException
     */
    public function handle(PaymentFailed $event): void
    {
        $cart = $event->payment->cart;
        if (! $cart->type->isCart()) {
            return;
        }
        resolve(CartStatusManager::class, [
            'cart' => $cart,
        ])
            ->drafted()
            ->save()
        ;
    }
}
