<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Database\Factories\CartFactory;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Entities\Payment;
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

    public function findItem(Model $entity): ?CartItem
    {
        return $this->items()
            ->where('entity_type', '=', get_class($entity))
            ->where('entity_id', '=', $entity->id)
            ->first();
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
        return $this->items->sum(function ($item) {
            return $item->quantity * $item->final_price;
        });
    }
}
