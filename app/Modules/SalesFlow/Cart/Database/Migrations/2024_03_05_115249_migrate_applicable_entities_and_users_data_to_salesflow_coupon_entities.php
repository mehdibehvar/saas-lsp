<?php

use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use App\Modules\SalesFlow\Cart\Entities\ValueObjects\MustHaveEntities;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Coupon::query()->whereNotNull('applicable_entities')->orderBy('id')->chunkById(100, function ($coupons) {
            foreach ($coupons as $coupon) {
                $this->migrateFromCouponToApplicableEntities($coupon);
            }
        });

        Coupon::query()->whereNotNull('applicable_users')->orderBy('id')->chunkById(100, function ($coupons) {
            foreach ($coupons as $coupon) {
                $this->migrateFromCouponToApplicableUsers($coupon);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        CouponEntity::query()
            ->with(['coupon'])
            ->where('coupon_id', 80018)
            ->orderBy('id')
            ->each(function ($couponEntity) {
                $this->migrateFromCouponEntitiesToCoupon($couponEntity);
            });
    }

    private function migrateFromCouponToApplicableEntities(Coupon $coupon)
    {
        $applicableEntities = $coupon->applicable_entities;

        foreach ($applicableEntities->entities() as $entityType => $entityIds) {
            foreach ($entityIds as $id) {
                CouponEntity::query()->create([
                    'coupon_id' => $coupon->id,
                    'entity_type' => $entityType,
                    'entity_id' => $id,
                ]);
            }
        }
    }

    private function migrateFromCouponToApplicableUsers(Coupon $coupon)
    {
        $applicableUsers = $coupon->applicable_users;
        foreach ($applicableUsers as $id) {
            CouponEntity::query()->create([
                'coupon_id' => $coupon->id,
                'entity_type' => 'users',
                'entity_id' => $id,
            ]);
        }
    }

    private function migrateFromCouponEntitiesToCoupon(CouponEntity $couponEntity): bool
    {
        $couponEntity->coupon->refresh();

        if ($couponEntity->entity_type == 'lms_products') {
            $existedApplicableEntities = json_decode($couponEntity->coupon->applicable_entities ?? '', true) ?? [];

            $applicableEntities = array_merge(
                $existedApplicableEntities['lms_products'] ?? [],
                MustHaveEntities::fromArray([
                    "$couponEntity->entity_type,$couponEntity->entity_id"
                ])->entities()['lms_products']
            );

            $applicableEntities = ['lms_products' => $applicableEntities];

            return Coupon::query()
                ->where('id', $couponEntity->coupon->id)
                ->update(['applicable_entities' => $applicableEntities]);
        }

        if ($couponEntity->entity_type == 'users') {
            if (isset($coupon->applicable_users[$couponEntity->entity_id])) {
                return true;
            }

            $applicableUsers = array_merge($coupon->applicable_users ?? [], ["$couponEntity->entity_id"]);
            return Coupon::query()
                ->where('id', $couponEntity->coupon->id)
                ->update(['applicable_users' => $applicableUsers]);
        }

        return false;
    }
};
