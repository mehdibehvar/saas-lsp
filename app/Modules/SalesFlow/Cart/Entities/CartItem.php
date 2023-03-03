<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Database\Factories\CartFactory;
use App\Modules\SalesFlow\Cart\Database\Factories\CartItemFactory;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
 */
class CartItem extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected static function newFactory(): CartItemFactory
    {
        return CartItemFactory::new();
    }

    public static function calculateFinalPrice($price, ?Coupon $coupon): float|int
    {
        if (! $coupon) {
            return $price;
        }

        if ($coupon->type == CouponType::PERCENT) {
            return floor($price - (($price * $coupon->value) / 100));
        }

        return $price - $coupon->value;
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }
}
