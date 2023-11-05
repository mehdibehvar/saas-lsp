<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\Database\Factories\CouponFactory;
use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property-read int $id
 * @property int $creator_id
 * @property string $label
 * @property CouponType $type
 * @property int $value
 * @property int $capacity
 * @property int $available_count
 * @property int $min_cart_price
 * @property int $limit_per_user
 *
 * @property int $owner_id
 * @property string $owner_type
 *
 * @property array $applicable_users
 * @property array $applicable_entities
 * @property array $must_have_entities
 *
 * @property boolean $is_grouped
 * @property boolean $apply_separately_to_all
 *
 * @property Carbon $expires_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property User $creator
 * @property HasMany $carts
 * @property HasMany $items
 */
class Coupon extends Model
{
    use HasFactory, HasAttachment, SoftDeletes;

    protected $table = 'salesflow_coupons';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => CouponType::class,
        'is_grouped' => 'boolean',
        'apply_separately_to_all' => 'boolean',
        'applicable_entities' => 'array',
        'must_have_entities' => 'array',
        'applicable_users' => 'array',
    ];

    protected $dates = ['expires_at'];

    protected static function newFactory(): CouponFactory
    {
        return CouponFactory::new();
    }

    public static function newLabel(): string
    {
        return strtolower(Str::random(8));
    }

    public function prepareCoupon(CouponData $couponData)
    {
        $this->creator_id = $couponData->creatorId;
        $this->label = $couponData->label;
        $this->type = $couponData->type;
        $this->value = $couponData->value;
        $this->capacity = $couponData->capacity;
        $this->available_count = $couponData->availableCount;
        $this->min_cart_price = $couponData->minCartPrice;
        $this->expires_at = $couponData->expiresAt;
        $this->applicable_users = $couponData->applicableUsers;
        $this->applicable_entities = $couponData->applicableEntities;
        $this->must_have_entities = $couponData->mustHaveEntities;
        $this->apply_separately_to_all = $couponData->applySeparatelyToAll;
        $this->limit_per_user = $couponData->limitPerUser;
        $this->owner_type = $couponData->ownerType;
        $this->owner_id = $couponData->ownerId;

        return $this;
    }

    public function isActive()
    {
        return (!$this->expires_at || $this->expires_at > now()) && $this->available_count > 0;
    }

    public function decrementAvailableCount()
    {
        --$this->available_count;

        return $this;
    }

    public function isApplicableUser(User $user): bool
    {
        return !$this->applicable_users || in_array($user->id, $this->applicable_users);
    }

    public function isApplicableCartEntities(Cart $cart): bool
    {
        if ($this->isEmptyApplicableEntities()) {
            return true;
        }

        foreach ($this->applicable_entities as $table => $ids) {
            if (!$ids) {
                continue;
            }

            if (!in_array($table, EntitiesMap::allTableName())) {
                continue;
            }

            if (!$cart->items()
                ->where('entity_type', '=', $table)
                ->whereIn('entity_id', $ids)
                ->exists()) {
                return false;
            }
        }

        return true;
    }

    public function isEmptyApplicableEntities()
    {
        if (!$this->applicable_entities) {
            return true;
        }

        foreach ($this->applicable_entities as $ids) {
            if (is_array($ids) && !empty($ids)) {
                return false;
            }
        }

        return true;
    }

    public function haveUserEntities(User $user): bool
    {
        if ($this->isEmptyMostHaveEntities()) {
            return true;
        }

        foreach ($this->must_have_entities as $table => $ids) {
            if (!$ids) {
                continue;
            }

            if (!in_array($table, EntitiesMap::allTableName())) {
                continue;
            }

            if (!Enrollment::query()
                ->where('user_id', '=', $user->id)
                ->whereIn('entity_id', $ids)
                ->where('entity_type', $table)
                ->where('is_active', '=', true)
                ->exists()) {
                return false;
            }
        }

        return true;
    }

    public function isEmptyMostHaveEntities()
    {
        if (!$this->must_have_entities) {
            return true;
        }

        foreach ($this->must_have_entities as $ids) {
            if (is_array($ids) && !empty($ids)) {
                return false;
            }
        }

        return true;
    }

    public function hasUserUsedMoreThanLimitPerUser(User $user): bool
    {
        $numberUsed = $this->carts()
            ->where('status', '=', CartStatus::PAID)
            ->where('user_id', '=', $user->id)->count();

        return $numberUsed >= $this->limit_per_user;
    }

    public function isCartPriceLessThanMinCartPrice(Cart $cart): bool
    {
        return $this->min_cart_price && $this->min_cart_price > $cart->total_price;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'coupon_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class, 'coupon_id');
    }
}
