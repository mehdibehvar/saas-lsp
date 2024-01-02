<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Utilities;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Illuminate\Database\Eloquent\Model;

class CouponUtility
{
    public static function applyOnPrice(
        int|float $price,
        string|CouponType $couponType,
        int $couponValue
    ): int|float {
        if (is_string($couponType)) {
            $couponType = CouponType::from($couponType);
        }

        if ($couponType === CouponType::PERCENT) {
            return max(floor($price - (($price * $couponValue) / 100)), 0);
        }

        return max($price - $couponValue, 0);
    }

    public static function doesCouponBelongToEntity(Coupon $coupon, Model $entity): bool
    {
        if (! $coupon->applicable_entities) {
            return true;
        }

        $table = $entity->getTable();
        if (! isset($coupon->applicable_entities[$table])) {
            return false;
        }

        $entity_ids = $coupon->applicable_entities[$table];
        if (in_array($entity->id, $entity_ids, true)) {
            return true;
        }

        return false;
    }

    public static function getAllCartCoupons(Cart $cart): array
    {
        $cart->loadMissing(['items', 'items.coupon']);
        $coupons = [$cart->coupon];
        /** @var CartItem $item */
        foreach ($cart->items as $item) {
            // Ignore duplicate
            if (in_array($item->coupon, $coupons)) {
                continue;
            }
            $coupons[] = $item->coupon;
        }

        return array_filter($coupons);
    }
}
