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
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CouponType;

class CouponUtility
{
    public static function discount(
        float|int $price,
        CouponType|string $couponType,
        int $couponValue
    ): float|int
    {
        if (\is_string($couponType)) {
            $couponType = CouponType::from($couponType);
        }

        if (CouponType::PERCENT === $couponType) {
            return max(floor(($price * $couponValue) / 100), 0);
        }

        return max($couponValue, 0);
    }

    public static function applyOnPrice(
        float|int $price,
        CouponType|string $couponType,
        int $couponValue
    ): float|int {
        if (\is_string($couponType)) {
            $couponType = CouponType::from($couponType);
        }

        if (CouponType::PERCENT === $couponType) {
            return max(floor($price - (($price * $couponValue) / 100)), 0);
        }

        return max($price - $couponValue, 0);
    }

    public static function getAllCartCoupons(Cart $cart): array
    {
        $cart->loadMissing(['items', 'items.coupon']);
        $coupons = [$cart->coupon];

        /** @var CartItem $item */
        foreach ($cart->items as $item) {
            // Ignore duplicate
            if (\in_array($item->coupon, $coupons, true)) {
                continue;
            }
            $coupons[] = $item->coupon;
        }

        return array_filter($coupons);
    }
}
