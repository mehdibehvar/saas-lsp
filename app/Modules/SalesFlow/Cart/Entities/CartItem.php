<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Database\Factories\CartItemFactory;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Utilities\CartUtil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property-read int $id
 * @property int $cart_id
 * @property int $coupon_id
 * @property string $entity_type
 * @property id $entity_id
 * @property int $price
 * @property int $final_price
 * @property int $quantity
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property Cart $cart
 * @property Coupon $coupon
 * @property Model $entity
 */
class CartItem extends Model
{
    use HasFactory;

    protected $table = 'salesflow_cart_items';

    protected $guarded = ['id'];

    protected static function newFactory(): CartItemFactory
    {
        return CartItemFactory::new();
    }

    public static function newItem(Cart $cart, Model $entity, ?Coupon $coupon = null, $quantity = 1): self
    {
        $item = self::query()
            ->where('cart_id', '=', $cart->id)
            ->where('entity_type', '=', $entity->getMorphClass())
            ->where('entity_id', '=', $entity->id)
            ->first();
        if ($item) {
            return $item;
        }

        $item = new self();
        $item->cart_id = $cart->id;
        if ($coupon && CartUtil::doesCouponBelongToProduct($coupon, $entity)) {
            $item->coupon_id = $coupon->id;
        }
        $item->entity_type = $entity->getMorphClass();
        $item->entity_id = $entity->id;
        $item->price = $entity->price ?? $entity->payload['price'];
        $item->final_price = $item->calculateFinalPrice();
        $item->quantity = $quantity;
        $item->save();

        return $item;
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }

    public function calculateFinalPrice(): float|int
    {
        if (! $this->coupon) {
            return $this->price;
        }

        if ($this->coupon->type == CouponType::PERCENT) {
            return floor($this->price - (($this->price * $this->coupon->value) / 100));
        }

        return $this->price - $this->coupon->value;
    }
}
