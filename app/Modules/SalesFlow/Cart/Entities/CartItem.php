<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Modules\SalesFlow\Cart\Database\Factories\CartItemFactory;
use App\Modules\SalesFlow\Cart\Utilities\CouponUtility;
use App\Modules\Shop\Entities\Variant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use RuntimeException;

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

    public function calculateFinalPrice(): float|int
    {
        if ($this->coupon) {
            return CouponUtility::applyOnPrice(
                $this->price,
                $this->coupon->type,
                $this->coupon->value
            );
        }

        $cart = $this->cart;
        if (! $cart) {
            throw new RuntimeException("The cart item with id '{$this->id}' is not connected to any cart!");
        }
        $cartCoupon = $cart->coupon;
        if (! $cartCoupon) {
            return (float) $this->price;
        }

        // When have coupon for cart.
        if ($cartCoupon->type->isPercent()) {
            // When coupon type is percent.
            return (float) max(floor($this->price - (($this->price * $cartCoupon->value) / 100)), 0);
        }

        // When coupon type is amount.
        $percent = ($cart->coupon->value * 100) / $cart->total_price;

        return (float) max(floor($this->price - (($this->price * $percent) / 100)), 0);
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
