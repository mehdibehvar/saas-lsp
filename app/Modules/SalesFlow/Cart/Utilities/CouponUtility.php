<?php

namespace App\Modules\SalesFlow\Cart\Utilities;

use App\Modules\SalesFlow\Cart\Enums\CouponType;

class CouponUtility
{
    public static function applyCouponOnPrice(int|float $price, string|CouponType $couponType, int $couponValue)
    {
        if (is_string($couponType)) {
            $couponType = CouponType::from($couponType);
        }

        if ($couponType == CouponType::PERCENT) {
            return max(floor($price - (($price * $couponValue) / 100)), 0);
        }

        return max($price - $couponValue, 0);
    }
}
