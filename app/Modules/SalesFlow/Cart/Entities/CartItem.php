<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Modules\SalesFlow\Cart\Database\Factories\CartItemFactory;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Utilities\CartUtil;
use Illuminate\Database\Eloquent\Model;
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
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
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

    public static function newItem(Cart $cart, Model $entity, ?Coupon $coupon = null, ?Model $variant = null, $quantity = 1): self
    {
        $item = self::query()
            ->where('cart_id', '=', $cart->id)
            ->where('entity_type', '=', $entity->getMorphClass())
            ->where('entity_id', '=', $entity->id)
            ->when($variant,
                fn ($query) => $query->where('variant_type', '=', $variant->getMorphClass())->where('variant_id', '=', $variant->id)
            )
            ->first();
        if ($item) {
            return $item;
        }

        $item = new self();
        $item->cart_id = $cart->id;
        if ($coupon && CartUtil::doesCouponBelongToProduct($coupon, $entity)) {
            $item->coupon_id = $coupon->id;
        }
        if ($entity->getMorphClass() === 'shop_products' && $variant) {
            $item->variant_type = $variant->getMorphClass();
            $item->variant_id = $variant->id;
            $price = $variant->price_percent ?? $variant->price;
        } else {
            $price = $entity->price ?? $entity->payload['price'];
        }
        $item->entity_type = $entity->getMorphClass();
        $item->entity_id = $entity->id;
        $item->price = $price;
        $item->final_price = $item->calculateFinalPrice();
        $item->quantity = $quantity;
        $item->save();

        return $item;
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function variant(): MorphTo
    {
        return $this->morphTo();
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

    public function calculateFinalPrice(): float|int
    {
        if (! $this->coupon) {
            return $this->price;
        }

        if ($this->coupon->type == CouponType::PERCENT) {
            return max(floor($this->price - (($this->price * $this->coupon->value) / 100)), 0);
        }

        return max($this->price - $this->coupon->value, 0);
    }

    public function amountPaidForThisItem()
    {
        // When have special coupon for this item.
        if ($this->coupon) {
            return $this->final_price;
        }

        $cart = $this->cart;
        $cartCoupon = $cart->coupon;
        if (! $cartCoupon) {
            return $this->final_price;
        }

        // When have coupon for cart.
        if ($cartCoupon->type->isPercent()) {
            // When coupon type is percent.
            return max(floor($this->final_price - (($this->final_price * $cartCoupon->value) / 100)), 0);
        }

        // When coupon type is amount.
        $percent = ($cart->coupon->value * 100) / $cart->total_price;
        return max(floor($this->final_price - (($this->final_price * $percent) / 100)), 0);
    }
}
