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

use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use App\Modules\SalesFlow\Cart\Entities\ValueObjects\MustHaveEntities;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Coupon::query()->whereNotNull('applicable_entities')->orderBy('id')->chunkById(100, function ($coupons): void {
            foreach ($coupons as $coupon) {
                $this->migrateFromCouponToApplicableEntities($coupon);
            }
        });

        Coupon::query()->whereNotNull('applicable_users')->orderBy('id')->chunkById(100, function ($coupons): void {
            foreach ($coupons as $coupon) {
                $this->migrateFromCouponToApplicableUsers($coupon);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        CouponEntity::query()
            ->with(['coupon'])
            ->orderBy('id')
            ->each(function ($couponEntity): void {
                $this->migrateFromCouponEntitiesToCoupon($couponEntity);
            })
        ;
    }

    private function migrateFromCouponToApplicableEntities(Coupon $coupon): void
    {
        $applicableEntities = json_decode($coupon->applicable_entities ?? '', true) ?? [];

        foreach ($applicableEntities->entities() as $entityType => $entityIds) {
            foreach ($entityIds as $id) {
                CouponEntity::query()->firstOrCreate([
                    'coupon_id'   => $coupon->id,
                    'entity_type' => $entityType,
                    'entity_id'   => $id,
                ]);
            }
        }
    }

    private function migrateFromCouponToApplicableUsers(Coupon $coupon): void
    {
        $applicableUsers = json_decode($coupon->applicable_users ?? '', true) ?? [];
        foreach ($applicableUsers as $id) {
            CouponEntity::query()->firstOrCreate([
                'coupon_id'   => $coupon->id,
                'entity_type' => 'users',
                'entity_id'   => $id,
            ]);
        }
    }

    private function migrateFromCouponEntitiesToCoupon(CouponEntity $couponEntity): bool
    {
        $couponEntity->coupon->refresh();

        if ('lms_products' === $couponEntity->entity_type) {
            $existedApplicableEntities = json_decode($couponEntity->coupon->applicable_entities ?? '', true) ?? [];

            $applicableEntities = array_merge(
                $existedApplicableEntities['lms_products'] ?? [],
                MustHaveEntities::fromArray([
                    "{$couponEntity->entity_type},{$couponEntity->entity_id}",
                ])->entities()['lms_products']
            );

            $applicableEntities = [
                'lms_products' => $applicableEntities,
            ];

            return (bool)Coupon::query()
                ->where('id', $couponEntity->coupon->id)
                ->update([
                    'applicable_entities' => $applicableEntities,
                ])
            ;
        }

        if ('users' === $couponEntity->entity_type) {
            if (isset($coupon->applicable_users[$couponEntity->entity_id])) {
                return true;
            }

            $applicableUsers = array_merge($coupon->applicable_users ?? [], ["{$couponEntity->entity_id}"]);

            return (bool)Coupon::query()
                ->where('id', $couponEntity->coupon->id)
                ->update([
                    'applicable_users' => $applicableUsers,
                ])
            ;
        }

        return false;
    }
};
