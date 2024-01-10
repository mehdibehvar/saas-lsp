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

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Models\BaseModel;
use App\Modules\SalesFlow\Cart\Database\Factories\CartItemFactory;
use App\Modules\SalesFlow\Cart\Utilities\CouponUtility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * @property int    $id
 * @property int    $cart_id
 * @property int    $coupon_id
 * @property string $entity_type
 * @property int    $entity_id
 * @property string $variant_type
 * @property int    $variant_id
 * @property int    $price
 * @property int    $final_price
 * @property int    $quantity
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Cart   $cart
 * @property Coupon $coupon
 * @property Model  $entity
 */
class CartItem extends BaseModel
{
    use HasFactory;

    protected $table = 'salesflow_cart_items';

    protected $guarded = ['id'];

    public static function newItem(
        Cart $cart,
        Model $entity,
        ?Coupon $coupon = null,
        ?Model $variant = null,
        $quantity = 1
    ): self {
        $item = self::query()
            ->where('cart_id', '=', $cart->id)
            ->where('entity_type', '=', $entity->getMorphClass())
            ->where('entity_id', '=', $entity->id)
            ->when(
                $variant,
                static fn ($query) => $query->where('variant_type', '=', $variant->getMorphClass())->where('variant_id', '=', $variant->id)
            )
            ->first()
        ;
        if ($item) {
            return $item;
        }

        $item          = new self();
        $item->cart_id = $cart->id;
        if ($coupon && CouponUtility::doesCouponBelongToEntity($coupon, $entity)) {
            $item->coupon_id = $coupon->id;
        }
        if ('shop_products' === $entity->getMorphClass() && $variant) {
            $item->variant_type = $variant->getMorphClass();
            $item->variant_id   = $variant->id;
            $price              = $variant->price_percent ?? $variant->price;
        } else {
            $price = $entity->price ?? $entity->payload['price'];
        }
        $item->entity_type = $entity->getMorphClass();
        $item->entity_id   = $entity->id;
        $item->price       = $price;
        $item->final_price = $item->calculateFinalPrice();
        $item->quantity    = $quantity;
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
        if ($this->coupon) {
            return CouponUtility::applyOnPrice(
                $this->price,
                $this->coupon->type,
                $this->coupon->value
            );
        }

        $cart = $this->cart;
        if (!$cart) {
            throw new \RuntimeException("The cart item with id '{$this->id}' is not connected to any cart!");
        }
        $cartCoupon = $cart->coupon;
        if (!$cartCoupon) {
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

    protected static function newFactory(): CartItemFactory
    {
        return CartItemFactory::new();
    }
}
