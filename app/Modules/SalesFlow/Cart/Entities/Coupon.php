<?php

namespace App\Modules\SalesFlow\Cart\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Database\Factories\CouponFactory;
use App\Modules\SalesFlow\Cart\Enums\CouponType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * @property-read int $id
 * @property int $creator_id
 * @property int $user_id For what user?
 * @property string $label
 * @property CouponType $type
 * @property int $value
 * @property int $capacity
 * @property array $available_count
 * @property array $min_cart_price
 *
 * @property json $applicable_entities
 * @property json $must_have_entities
 *
 * @property boolean $is_grouped
 *
 * @property \Illuminate\Support\Carbon $expires_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property User $creator
 * @property User $user
 */
class Coupon extends Model
{
    use HasFactory, HasAttachment;

    protected $guarded = ['id'];

    protected $casts = [
        'type' => CouponType::class,
        'is_grouped' => 'boolean',
        'applicable_entities' => 'array',
        'must_have_entities' => 'array',
    ];

    protected $dates = ['expires_at'];

    protected static function newFactory(): CouponFactory
    {
        return CouponFactory::new();
    }

    public static function newLabel(): string
    {
        return Str::random(8);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
