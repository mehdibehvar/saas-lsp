<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Database\Factories\CartFactory;
use App\Modules\SalesFlow\Cart\Enums\CartSourceDevice;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use App\Modules\SalesFlow\Cart\Events\CartCreated;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\SalesFlow\Utilities\RequestUserAgent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property int $user_id
 * @property int $coupon_id
 * @property int $total_price
 * @property int $final_price
 * @property int $items_count
 * @property string $ip
 * @property CartStatus $status
 * @property CartSourceDevice $source_device
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read User $user
 * @property-read Coupon $coupon
 * @property-read Collection|CartItem[] $items
 * @property-read HasMany $payments
 */
class Cart extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'salesflow_carts';

    protected $guarded = ['id'];

    protected $casts = [
        'status' => CartStatus::class,
        'source_device' => CartSourceDevice::class,
    ];

    protected static function newFactory(): CartFactory
    {
        return CartFactory::new();
    }

    public static function init(User $user, $ip): self
    {
        $cart = self::query()
            ->where('user_id', '=', $user->id)
            ->whereIn('status', [CartStatus::DRAFT->value, CartStatus::PENDING->value, CartStatus::FAILED->value])
            ->first();

        if (!$cart) {
            $cart = new self;
            $cart->user_id = $user->id;
            $cart->ip = $ip;
            $cart->status = CartStatus::DRAFT;
            $cart->source_device = RequestUserAgent::isMobile() ? CartSourceDevice::APP : CartSourceDevice::WEB;
            $cart->save();

            event(new CartCreated($cart, $user));
        }

        return $cart;
    }

    public function findItem(Model $entity): ?CartItem
    {
        return $this->items()
            ->where('entity_type', '=', $entity->getMorphClass())
            ->where('entity_id', '=', $entity->id)
            ->first();
    }

    /**
     * @throws CartException
     */
    public function pending()
    {
        if ($this->status->isLocked()) {
            CartException::cartCannotBePaid();
        }

        $this->status = CartStatus::PENDING;

        return $this;
    }

    /**
     * @throws CartException
     */
    public function paid()
    {
        if ($this->status->isLocked()) {
            CartException::cartCannotBePaid();
        }

        $this->status = CartStatus::PAID;

        return $this;
    }

    /**
     * @throws CartException
     */
    public function failed()
    {
        if ($this->status->isLocked()) {
            CartException::cartCannotBeFailed();
        }

        $this->status = CartStatus::FAILED;

        return $this;
    }

    public function getAllCoupons(): array
    {
        $this->loadMissing(['items', 'items.coupon']);
        $coupons = [$this->coupon];
        foreach ($this->items as $item) {
            /* @var CartItem $item */
            $coupons[] = $item->coupon;
        }

        return array_filter($coupons);
    }

    public function hasInactiveCoupon(): bool
    {
        /* @var Coupon[] $coupons */
        $coupons = $this->getAllCoupons();
        foreach ($coupons as $coupon) {
            if (!$coupon->isActive()) {
                return true;
            }
        }

        return false;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }

    public function hasCoupon(): bool
    {
        return $this->coupon_id || $this->items()->has('coupon')->exists();
    }

    public function hasSpecialCoupon(Coupon $coupon): bool
    {
        if ($this->coupon_id == $coupon->id) {
            return true;
        }

        return $this->items()
            ->whereHas('coupon', fn(Builder $query) => $query->where('id', '=', $coupon->id))
            ->exists();
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class, 'cart_id');
    }

    public function shopProductItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'cart_id')->where('entity_type', 'shop_products');
    }

    public function lmsProductItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'cart_id')->where('entity_type', 'lms_products');
    }

    public function hlmsCourseItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'cart_id')->where('entity_type', 'hlms_courses');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'cart_id');
    }

    public function successPayment(): Payment
    {
        return $this->payments
            ->where('status', '=', PaymentStatus::PAID)
            ->first();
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

        if (!$this->coupon) {
            return $finalItemsPrice;
        }

        if ($this->coupon->type == CouponType::PERCENT) {
            return max(floor($finalItemsPrice - (($finalItemsPrice * $this->coupon->value) / 100)), 0);
        }

        return max($finalItemsPrice - $this->coupon->value, 0);
    }
}
