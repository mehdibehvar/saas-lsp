<?php

use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\SalesFlow\Cart\Entities\CouponEntity;
use App\Modules\SalesFlow\Cart\Entities\ValueObjects\MustHaveEntities;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Coupon::query()->whereNotNull('applicable_entities')->orderBy('id')->chunkById(100, function ($coupons){
            foreach($coupons as $coupon){
                $this->migrateFromCouponToApplicableEntities($coupon);
            }
        });

        Coupon::query()->whereNotNull('applicable_users')->orderBy('id')->chunkById(100, function ($coupons){
            foreach($coupons as $coupon){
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
        CouponEntity::query()->orderBy('id')->chunkById(100, function ($couponEntities){
            foreach($couponEntities as $couponEntity){
                $this->migrateFromCouponEntitiesToCoupon($couponEntity);
            }
        });
    }

    private function migrateFromCouponToApplicableEntities(Coupon $coupon)
    {
        $applicableEntities = $coupon->applicable_entities;

        foreach($applicableEntities->entities() as $entityType => $entityIds){
            foreach($entityIds as $id){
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
        foreach($applicableUsers as $id){
            CouponEntity::query()->create([
                'coupon_id' => $coupon->id,
                'entity_type' => 'users',
                'entity_id' => $id,
            ]);
        }
    }

    private function migrateFromCouponEntitiesToCoupon(CouponEntity $couponEntity): bool
    {
        $coupon = Coupon::query()
        ->where('id', $couponEntity->coupon_id)
        ->first();

        if($couponEntity->entity_type == 'lms_products'){
            $coupon->applicable_entities = MustHaveEntities::fromArray([
                "$couponEntity->entity_type,$couponEntity->entity_id"
            ]);

            return $coupon->save();
        }

        if($couponEntity->entity_type == 'users'){
            if(isset($coupon->applicable_users[$couponEntity->entity_id])){
                return true;
            }

            $coupon->applicable_users = array_merge($coupon->applicable_users ?? [], [$couponEntity->entity_id]);
            return $coupon->save();
        }

        return false;
    }
};
