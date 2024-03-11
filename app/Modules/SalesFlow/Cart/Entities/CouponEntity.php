<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Models\BaseModel;
use App\Modules\SalesFlow\Cart\DTOs\CouponEntitiesDTO;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $id
 * @property int $coupon_id
 * @property string $entity_type
 * @property int $entity_id
 */
class CouponEntity extends BaseModel
{
    protected $table = 'salesflow_coupon_entities';

    protected $guarded = [];

    public static function sync(Coupon $coupon,CouponEntitiesDTO $couponEntitiesData): bool
    {
        $mustBeDeletedIds = array_diff(
            $coupon->couponEntities->pluck('id')->toArray(),
            $couponEntitiesData->allAsCollection()->pluck('id')->toArray()
        );

        self::query()->whereIn('id', $mustBeDeletedIds)->delete();

        foreach ($couponEntitiesData->allAsArray() as $couponEntity) {
            self::query()
                ->updateOrCreate(
                    [
                        'coupon_id' => $couponEntity['coupon_id'],
                        'entity_type' => $couponEntity['entity_type'],
                        'entity_id' => $couponEntity['entity_id'],
                    ]
                );
        }

        return true;
    }

    public function entity(): MorphTo
    {
        return $this->morphTo();
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }
}
