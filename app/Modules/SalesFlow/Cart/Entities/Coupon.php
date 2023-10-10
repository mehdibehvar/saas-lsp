<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\Database\Factories\CouponFactory;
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
 * @property string $source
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
 * @property User $user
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

    public static function storeCoupon(array $data, User $creator, ?Coupon $coupon)
    {
        $coupon = $coupon ?? new self();
        $coupon->creator_id = $creator->id;
        $coupon->label = strtolower($data['label']);
        $coupon->type = $data['type'];
        $coupon->value = $data['value'];
        $coupon->capacity = $data['capacity'];
        $coupon->available_count = $data['capacity'];
        $coupon->min_cart_price = $data['min_cart_price'];
        $coupon->expires_at = $data['expires_at'];
        $coupon->applicable_users = $data['applicable_users'] ?? null;
        $coupon->applicable_entities = self::separateEntities($data['applicable_entities'] ?? null);
        $coupon->must_have_entities = self::separateEntities($data['must_have_entities'] ?? null);
        $coupon->apply_separately_to_all = isset($data['apply_separately_to_all']);
        $coupon->source = $data['source'] ?? null;
        $coupon->save();

        return $coupon;
    }

    private static function separateEntities(?array $data)
    {
        if (!$data) {
            return;
        }

        $result = [];
        foreach ($data as $entity) {
            [$entityType, $entityId] = explode(',', $entity);
            $result[$entityType][] = $entityId;
        }

        return $result;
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

            // TODO: check ignore refunded enrollment
            if (!Enrollment::query()
                ->where('user_id', '=', $user->id)
                ->whereIn('entity_id', $ids)
                ->where('entity_type', $table)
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

    public function hasUserUsedTheCoupon(User $user): bool
    {
        return $this->carts()
            ->where('status', '=', CartStatus::PAID)
            ->where('user_id', '=', $user->id)->exists();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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
