<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Database\Factories\CartFactory;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $id
 * @property int $user_id
 * @property int $coupon_id
 * @property int $total_price
 * @property int $final_price
 * @property int $items_count
 * @property string $ip
 * @property CartStatus $status
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property User $user
 * @property Coupon $coupon
 * @property HasMany $items
 * @property HasMany $payments
 */
class Cart extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'salesflow_carts';

    protected $guarded = ['id'];

    protected $casts = [
        'status' => CartStatus::class,
    ];

    protected static function newFactory(): CartFactory
    {
        return CartFactory::new();
    }

    public static function init(User $user, $ip): self
    {
        $cart = self::query()
            ->where('user_id', '=', $user->id)
            ->whereIn('status', [CartStatus::DRAFT->value, CartStatus::PENDING->value])
            ->first();

        if (! $cart) {
            $cart = new self;
            $cart->user_id = $user->id;
            $cart->ip = $ip;
            $cart->status = CartStatus::DRAFT;
            $cart->save();
        }

        return $cart;
    }

    public function findItem(Model $entity): ?CartItem
    {
        return $this->items()
            ->where('entity_type', '=', get_class($entity))
            ->where('entity_id', '=', $entity->id)
            ->first();
    }

    public function pending()
    {
        if (
            $this->status->is(CartStatus::CANCELED) ||
            $this->status->is(CartStatus::EXPIRED) ||
            $this->status->is(CartStatus::PAID)
        ) {
            CartException::cartCannotBePaid();
        }

        $this->status = CartStatus::PENDING;

        return $this;
    }

    public function paid()
    {
        if (
            $this->status === CartStatus::PAID ||
            $this->status === CartStatus::EXPIRED ||
            $this->status === CartStatus::CANCELED
        ) {
            CartException::cartCannotBePaid();
        }

        $this->status = CartStatus::PAID;

        return $this;
    }

    public function failed()
    {
        if (
            $this->status === CartStatus::PAID ||
            $this->status === CartStatus::EXPIRED ||
            $this->status === CartStatus::CANCELED
        ) {
            CartException::cartCannotBeFailed();
        }

        $this->status = CartStatus::FAILED;

        return $this;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class, 'cart_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'cart_id');
    }

    public function calculateTotalPrice()
    {
        return $this->items->sum(function ($item) {
            return $item->quantity * $item->price;
        });
    }

    public function calculateFinalPrice(): float|int
    {
        $finalItemsPrice = $this->items->sum(function ($item) {
            return $item->quantity * $item->final_price;
        });

        if (! $this->coupon) {
            return $finalItemsPrice;
        }

        if ($this->coupon->type == CouponType::PERCENT) {
            return floor($finalItemsPrice - (($finalItemsPrice * $this->coupon->value) / 100));
        }

        return $finalItemsPrice - $this->coupon->value;
    }
}
