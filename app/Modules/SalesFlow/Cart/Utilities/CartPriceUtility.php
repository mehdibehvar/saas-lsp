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

namespace App\Modules\SalesFlow\Cart\Utilities;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;

class CartPriceUtility
{
    public static function calculateTotalPrice(Cart $cart)
    {
        // We need to reload items relation.
        return $cart
            ->items()
            ->get()
            ->sum(static function ($item) {
                return $item->quantity * $item->price;
            })
        ;
    }

    public static function calculateFinalPrice(Cart $cart): float|int
    {
        /**
         * We need to reload coupon relation.
         * And reload items.
         *
         * @var Coupon $coupon
         */
        $coupon = $cart->coupon()->first();
        if (null === $coupon) {
            return $cart
                ->items()
                ->get()
                ->sum(static function ($item) {
                    return $item->quantity * $item->final_price;
                })
            ;
        }

        return CouponUtility::applyOnPrice(
            self::calculateTotalPrice($cart),
            $coupon->type,
            $coupon->value
        );
    }
}
