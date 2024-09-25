<?php

declare(strict_types=1);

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

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Utilities\PercentageCalculation;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Database\Factories\CouponFactory;
use App\Modules\SalesFlow\Cart\DTOs\CouponData;
use App\Modules\SalesFlow\Cart\Entities\Casts\CouponEntities;
use App\Modules\SalesFlow\Cart\Entities\ValueObjects\MustHaveEntities as CouponEntitiesObject;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int                  $id
 * @property int                  $creator_id
 * @property string               $label
 * @property CouponType           $type
 * @property int                  $value
 * @property int                  $capacity
 * @property int                  $available_count
 * @property int                  $min_cart_price
 * @property int                  $limit_per_user
 * @property int                  $owner_id
 * @property string               $owner_type
 * @property CouponEntitiesObject $must_have_entities
 * @property bool                 $is_grouped
 * @property bool                 $apply_separately_to_all
 * @property Carbon               $expires_at
 * @property Carbon               $created_at
 * @property Carbon               $updated_at
 * @property User                 $creator
 * @property Model                $ownerEntity
 * @property HasMany              $carts
 * @property HasMany              $items
 */
class Coupon extends BaseModel implements HasCoreMedia
{
    use HasAttachment;
    use HasFactory;
    use SoftDeletes;
    use InteractsWithCoreMedia;

    protected $table = 'salesflow_coupons';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => CouponType::class,
        'is_grouped' => 'boolean',
        'apply_separately_to_all' => 'boolean',
        'must_have_entities' => CouponEntities::class,
    ];

    protected $dates = ['expires_at'];

    public static function newLabel(string $prefix = '', ?int $maxLabelLen = null, $tryTimes = 0): string
    {
        if ($maxLabelLen === null) {
            $maxLabelLen = config('coupon.max_label_len');
        }
        $strLen = max($maxLabelLen - strlen($prefix), 2);
        $label = $prefix.strtolower(Str::random($strLen));
        if (self::query()
            ->where('label', '=', $label)
            ->exists()) {
            if ($tryTimes > 3) {
                $maxLabelLen++;
                $tryTimes = 0;
            } else {
                $tryTimes++;
            }

            return self::newLabel($prefix, $maxLabelLen, $tryTimes);
        }

        return $label;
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
        $this->must_have_entities = $couponData->mustHaveEntities;
        $this->apply_separately_to_all = $couponData->applySeparatelyToAll;
        $this->limit_per_user = $couponData->limitPerUser;
        $this->owner_type = $couponData->ownerType;
        $this->owner_id = $couponData->ownerId;

        return $this;
    }

    public function isActive()
    {
        return (! $this->expires_at || $this->expires_at > now()) && $this->available_count > 0;
    }

    public function decrementAvailableCount()
    {
        $this->available_count--;

        return $this;
    }

    public function isApplicableUser(User $user): bool
    {
        $applicableUsers = $this->couponEntities()
            ->where('entity_type', (new User())->getMorphClass())
            ->pluck('entity_id')
            ->toArray();
        return ! $applicableUsers || \in_array($user->id, $applicableUsers, true);
    }

    public function hasUserUsedMoreThanLimitPerUser(User $user): bool
    {
        $numberUsed = Cart::query()
            ->where(function (Builder $query): void {
                $query->where('coupon_id', '=', $this->id)
                    ->orWhereHas('items', function (Builder $query): void {
                        $query->where('coupon_id', '=', $this->id);
                    });
            })
            ->where('status', '=', CartStatus::PAID)
            ->where('user_id', '=', $user->id)
            ->count();

        return $numberUsed >= $this->limit_per_user;
    }

    public function isCartPriceLessThanMinCartPrice(Cart $cart): bool
    {
        if ($this->min_cart_price === null) {
            return false;
        }

        return $this->min_cart_price > $cart->total_price;
    }

    public function getAvailableCountPercentAttribute(): int
    {
        return (int) PercentageCalculation::part($this->capacity - $this->available_count)
            ->whole($this->capacity)
            ->calculate();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'coupon_id');
    }

    public function paidCarts(): HasMany
    {
        return $this->carts()->where('status', CartStatus::PAID);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class, 'coupon_id');
    }

    public function paidItems(): HasMany
    {
        return $this->items()
            ->whereHas('cart', function (Builder $query) {
                $query->where('status', CartStatus::PAID);
            });
    }

    public function ownerEntity(): MorphTo
    {
        return $this->morphTo('owner');
    }

    public function couponEntities(): HasMany
    {
        return $this->hasMany(CouponEntity::class, 'coupon_id');
    }

    public function lmsProducts(): MorphToMany
    {
        return $this->morphedByMany(Product::class, 'entity', (new CouponEntity())->getMorphClass());
    }

    protected static function newFactory(): CouponFactory
    {
        return CouponFactory::new();
    }
}
