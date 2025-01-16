<?php

namespace App\Modules\SalesFlow\Cart\Services;

use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\DTOs\CouponEntitiesDTO;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use App\Modules\SalesFlow\Cart\Mappers\CouponMapper;

class CouponService
{
    public function __construct()
    {
    }

    public function create(CouponData $data): Coupon
    {
        $coupon = CouponMapper::mapDTOToCoupon(new Coupon(), $data);
        $coupon->save();

        $entitiesData = new CouponEntitiesDTO(
            $coupon->id,
            $data->applicableUsers,
            $data->applicableEntities
        );
        CouponEntity::sync($coupon, $entitiesData);

        return $coupon;
    }

    public function update(Coupon $coupon, CouponData $data): Coupon
    {
        $coupon = CouponMapper::mapDTOToCoupon($coupon, $data);
        $coupon->save();

        $entitiesData = new CouponEntitiesDTO(
            $coupon->id,
            $data->applicableUsers,
            $data->applicableEntities
        );
        CouponEntity::sync($coupon, $entitiesData);

        return $coupon;
    }
}
