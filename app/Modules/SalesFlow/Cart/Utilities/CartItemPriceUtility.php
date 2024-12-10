<?php

namespace App\Modules\SalesFlow\Cart\Utilities;

use App\Models\Contracts\BaseModelContract;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;

class CartItemPriceUtility
{
    public static function calculateFinalPrice(
        int|float $price,
        Cart      $cart,
        ?Coupon   $coupon = null,
    ): float {
        if (null !== $coupon) {
            return CouponUtility::applyOnPrice(
                $price,
                $coupon->type,
                $coupon->value
            );
        }

        $cartCoupon = $cart->coupon;
        if (! $cartCoupon) {
            return (float)$price;
        }

        // When have coupon for cart.
        if ($cartCoupon->type->isPercent()) {
            // When coupon type is percent.
            return (float)max(floor($price - (($price * $cartCoupon->value) / 100)), 0);
        }

        // When coupon type is amount.
        $percent = ($cart->coupon->value * 100) / $cart->total_price;

        return (float)max(floor($price - (($price * $percent) / 100)), 0);
    }

    public static function getPriceEntity(BaseModelContract $entity, ?BaseModelContract $variant = null): float
    {
        if ($entity instanceof Product && null !== $variant) {
            return $variant->price_percent ?? $variant->getAttribute('price');
        }

        return $entity->getAttribute('price')
            ?? $entity->payload['price']
            ?? 0;
    }
}
