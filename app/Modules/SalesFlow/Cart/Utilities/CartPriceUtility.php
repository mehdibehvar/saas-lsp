<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Utilities;

use App\Modules\SalesFlow\Cart\Entities\Cart;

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
        if (! $cart->coupon) {
            return $cart->items->sum(function ($item) {
                return $item->quantity * $item->final_price;
            });
        }

        return CouponUtility::applyOnPrice(
            self::calculateTotalPrice($cart),
            $cart->coupon->type,
            $cart->coupon->value
        );
    }
}
