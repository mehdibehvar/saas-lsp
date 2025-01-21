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

namespace App\Modules\SalesFlow\Cart\Services;

use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\DTOs\CouponEntitiesDTO;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Exceptions\Business\CouponException;
use App\Modules\SalesFlow\Cart\Mappers\CouponMapper;

class CouponService
{
    public function __construct()
    {
    }

    /**
     * @throws CouponException
     */
    public function create(CouponData $data): Coupon
    {
        $this->validateData($data);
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

    /**
     * @throws CouponException
     */
    public function update(Coupon $coupon, CouponData $data): Coupon
    {
        $this->validateData($data);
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

    /**
     * @throws CouponException
     */
    private function validateData(CouponData $data): void
    {
        if ($data->value < 0) {
            throw CouponException::valueLessThanZero();
        }

        if (CouponType::PERCENT === $data->type && $data->value > 100) {
            throw CouponException::percentageValueExceedsHundred();
        }
    }
}
