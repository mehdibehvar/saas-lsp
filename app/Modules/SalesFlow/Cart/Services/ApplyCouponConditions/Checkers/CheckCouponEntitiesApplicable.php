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

namespace App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Checkers;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\CheckApplyCouponDTO;
use App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions\Contracts\ApplyChecker;

class CheckCouponEntitiesApplicable extends ApplyChecker
{
    private const ACCESS_DENY = 'این کدتخفیف برای این %s قابل استفاده نیست';
    private const ENTITIES_APPLICABLE = [Product::class];

    public function check(CheckApplyCouponDTO $DTO): AccessResponse
    {
        if (!$this->isCouponApplicableToEntities($DTO->coupon, $DTO->entities)) {
            return AccessResponse::deny(
                sprintf(self::ACCESS_DENY, count($DTO->entities) > 1 ? 'محصولات' : 'محصول')
            );
        }

        return parent::check($DTO);
    }

    private function isCouponApplicableToEntities(Coupon $coupon, array $entities): bool
    {
        $couponEntities = $coupon
            ->couponEntities()
            ->where('entity_type', '!=', (new User())->getMorphClass())
            ->get()
        ;

        if ($couponEntities->isEmpty()) {
            return true;
        }

        foreach ($entities as $entity) {
            if (! in_array(get_class($entity), self::ENTITIES_APPLICABLE)) {
                return false;
            }
            $exist = $couponEntities
                ->where('entity_type', $entity->getMorphClass())
                ->where('entity_id', $entity->id)
                ->first();

            if (! $exist) {
                return false;
            }
        }

        return true;
    }
}
