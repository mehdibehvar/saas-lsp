<?php

namespace App\Modules\Marketing\Campaign\Traits;

use App\Models\CustomHasOneRelation;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;

trait HasPrimaryCoupon
{
    public function primaryCoupon(): CustomHasOneRelation
    {
        return $this->custom(Campaign::class, function ($relation){
            $couponTable   = (new Coupon)->getTable();
            $campaignTable = (new Campaign())->getTable();
            $now           = now();

            $entityType = $this->getMorphClass();
            $entityId = $this->id;
            $couponsIds = CouponEntity::query()
                ->where('entity_type', $entityType)
                ->where('entity_id', $entityId)
                ->pluck('coupon_id')
                ->toArray();

            $relation
                ->select([
                    "$couponTable.*",
                ])
                ->join($couponTable, function ($join) use ($couponTable, $campaignTable, $entityType) {
                    $join
                        ->on("$couponTable.owner_id", '=', "$campaignTable.id")
                        ->where("$couponTable.owner_type", '=', $campaignTable)
                        ->where("$couponTable.available_count", '>', 0);
                })
                ->whereIn("$couponTable.id", $couponsIds)
                ->where("$campaignTable.is_active", '=', true)
                ->whereDate("$campaignTable.starts_at", '<=', $now)
                ->whereDate("$campaignTable.ends_at", '>=', $now)
                ->orderByDesc("$couponTable.value")
                ->orderBy("$campaignTable.ends_at", 'ASC');
        });
    }
}
