<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Models\BaseModel;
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

    public function entity(): MorphTo
    {
        return $this->morphTo();
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }
}
