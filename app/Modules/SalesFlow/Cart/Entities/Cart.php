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

use App\Core\Comment\Entities\Comment;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Database\Factories\CartFactory;
use App\Modules\SalesFlow\Cart\Enums\CartSourceDevice;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\Shop\Entities\Product as ShopProduct;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int              $id
 * @property int              $user_id
 * @property int              $coupon_id
 * @property int              $creator_id
 * @property int              $total_price
 * @property int              $final_price
 * @property int              $items_count
 * @property int              $try_pay_count
 * @property string           $ip
 * @property CartStatus       $status
 * @property CartType         $type
 * @property bool             $hidden
 * @property bool             $is_installment
 * @property CartSourceDevice $source_device
 * @property Carbon           $expires_at
 * @property int              $checked_by
 * @property Carbon           $checked_at
 * @property Carbon           $created_at
 * @property Carbon           $updated_at
 *
 * Accessors
 * @property float $discount_amount
 *
 * Relations
 * @property User                  $user
 * @property User                  $checker
 * @property User                  $creator
 * @property Coupon                $coupon
 * @property CartItem[]|Collection $items
 * @property HasMany               $payments
 */
class Cart extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'salesflow_carts';

    protected $guarded = ['id'];

    protected $casts = [
        'status'         => CartStatus::class,
        'type'           => CartType::class,
        'source_device'  => CartSourceDevice::class,
        'hidden'         => 'boolean',
        'is_installment' => 'boolean',
    ];

    protected $dates = ['expires_at'];

    public function discountAmount(): Attribute
    {
        return new Attribute(
            get: function () {
                return $this->total_price - $this->final_price;
            },
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function checker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class, 'cart_id');
    }

    public function shopProductItems(): HasMany
    {
        return $this->items()->where('entity_type', (new ShopProduct())->getTable());
    }

    public function lmsProductItems(): HasMany
    {
        return $this->items()->where('entity_type', (new LMSProduct())->getTable());
    }

    public function hlmsCourseItems(): HasMany
    {
        return $this->items()->where('entity_type', (new Course())->getTable());
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'cart_id');
    }

    public function comment(): MorphOne
    {
        return $this->morphOne(Comment::class, 'entity');
    }

    public function checkedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }

    protected static function newFactory(): CartFactory
    {
        return CartFactory::new();
    }
}
