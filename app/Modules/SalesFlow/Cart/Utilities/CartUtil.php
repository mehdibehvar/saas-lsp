<?php

namespace App\Modules\SalesFlow\Cart\Utilities;

use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Database\Eloquent\Model;

class CartUtil
{
    public static function doesCouponBelongToProduct(Coupon $coupon, Model $entity)
    {
        if (! $coupon->applicable_entities) {
            return true;
        }

        $table = $entity->getTable();
        if (! isset($coupon->applicable_entities[$table])) {
            return false;
        }

        $entity_ids = $coupon->applicable_entities[$table];
        if (in_array($entity->id, $entity_ids)) {
            return true;
        }

        return false;
    }
}
