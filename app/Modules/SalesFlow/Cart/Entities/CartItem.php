<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Models\BaseModel;
use App\Modules\SalesFlow\Cart\Database\Factories\CartItemFactory;
use App\Modules\Shop\Entities\Variant;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property int $cart_id
 * @property int $coupon_id
 * @property string $entity_type
 * @property int $entity_id
 * @property string $variant_type
 * @property int $variant_id
 * @property int $price
 * @property int $final_price
 * @property int $quantity
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * Accessors
 * @property-read string $entity_title
 *
 * Relations
 * @property-read MorphTo|BaseModel $entity
 * @property-read MorphTo|Variant $variant
 * @property-read BelongsTo|Cart $cart
 * @property-read BelongsTo|Coupon $coupon
 * @property-read HasOne|Additive $additive
 */
class CartItem extends BaseModel
{
    use HasFactory;

    protected $table = 'salesflow_cart_items';

    protected $guarded = ['id'];

    protected static function newFactory(): CartItemFactory
    {
        return CartItemFactory::new();
    }

    public function entityTitle(): Attribute
    {
        return new Attribute(
            get: function () {
                if (null === $this->entity) {
                    return 'نامشخص';
                }

                return $this->entity->title ?? ($this->entity->name_fa ?? ($this->entity->title_fa ?? 'نامشخص'));
            },
        );
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity')->withTrashed();
    }

    public function variant(): MorphTo
    {
        return $this->morphTo()->withTrashed();
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }

    public function additive(): HasOne
    {
        return $this->hasOne(Additive::class);
    }
}
