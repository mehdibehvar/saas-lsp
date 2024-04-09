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

use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\SalesFlow\Cart\Database\Factories\CartFactory;
use App\Modules\SalesFlow\Cart\Enums\CartSourceDevice;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int              $id
 * @property int              $user_id
 * @property int              $coupon_id
 * @property int              $total_price
 * @property int              $final_price
 * @property int              $items_count
 * @property int              $try_pay_count
 * @property string           $ip
 * @property CartStatus       $status
 * @property bool             $hidden
 * @property CartSourceDevice $source_device
 * @property Carbon           $created_at
 * @property Carbon           $updated_at
 *
 * Accessors
 * @property float $discount_amount
 *
 * Relations
 * @property User                  $user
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
        'status'        => CartStatus::class,
        'source_device' => CartSourceDevice::class,
        'hidden'        => 'boolean',
    ];

    /**
     * @throws CartException
     */
    public function pending(): self
    {
        if ($this->status->isPaid()) {
            throw CartException::cartHasAlreadyPaid();
        }

        $this->status = CartStatus::PENDING;

        return $this;
    }

    /**
     * @throws CartException
     */
    public function paid(): self
    {
        if ($this->status->isPaid()) {
            throw CartException::cartHasAlreadyPaid();
        }

        $this->status = CartStatus::PAID;

        return $this;
    }

    /**
     * @throws CartException
     */
    public function drafted(): self
    {
        if ($this->status->isPaid()) {
            throw CartException::cartHasAlreadyPaid();
        }

        $this->status = CartStatus::DRAFT;

        return $this;
    }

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
        return $this->items()->where('entity_type', 'shop_products');
    }

    public function lmsProductItems(): HasMany
    {
        return $this->items()->where('entity_type', 'lms_products');
    }

    public function hlmsCourseItems(): HasMany
    {
        return $this->items()->where('entity_type', 'hlms_courses');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'cart_id');
    }

    public function successPayment(): Payment
    {
        return $this->payments
            ->where('status', '=', PaymentStatus::PAID)
            ->first()
        ;
    }

    protected static function newFactory(): CartFactory
    {
        return CartFactory::new();
    }
}
