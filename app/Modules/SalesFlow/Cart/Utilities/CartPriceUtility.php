<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Utilities;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;

class CartPriceUtility
{
    public static function calculateTotalPrice(Cart $cart)
    {
        return $cart->items->sum(function ($item) {
            return $item->quantity * $item->price;
        });
    }

    public static function calculateFinalPrice(Cart $cart): float|int
    {

        /**
         * We need to reload coupon relation.
         *
         * @var Coupon $coupon
         */
        $coupon = $cart->coupon()->first();
        if (null === $coupon) {
            return $cart->items->sum(function ($item) {
                return $item->quantity * $item->final_price;
            });
        }

        return CouponUtility::applyOnPrice(
            self::calculateTotalPrice($cart),
            $coupon->type,
            $coupon->value
        );
    }
}
