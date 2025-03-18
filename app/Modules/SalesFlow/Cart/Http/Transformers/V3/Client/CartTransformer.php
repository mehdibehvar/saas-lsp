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

namespace App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client;

use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client\PaymentTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class CartTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'user',
        'coupon',
        'items',
        'shopProductItems',
        'lmsProductItems',
        'hlmsCourseItems',
        'payments',
    ];

    protected array $defaultIncludes = [
        'payments',
    ];

    protected array $additionalFields = [
        'installment_paid_count',
        'installment_unpaid_count',
        'paid_progress_percent',
        'is_expired',
    ];

    public function includeUser(Cart $cart): Item
    {
        $user = $cart->user;

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }

    public function includeCoupon(Cart $cart): Item
    {
        $coupon = $cart->coupon;

        return $this->item($coupon, new CouponTransformer($this->request), 'coupon');
    }

    public function includeItems(Cart $cart): Collection
    {
        $items = $cart->items;

        return $this->collection($items, new CartItemTransformer($this->request), 'items');
    }

    public function includeShopProductItems(Cart $cart): Collection
    {
        $shopProductItems = $cart->shopProductItems;

        return $this->collection($shopProductItems, new CartItemTransformer($this->request), 'shopProductItems');
    }

    public function includeLmsProductItems(Cart $cart): Collection
    {
        $lmsProductItems = $cart->lmsProductItems;

        return $this->collection($lmsProductItems, new CartItemTransformer($this->request), 'lmsProductItems');
    }

    public function includeHlmsCourseItems(Cart $cart): Collection
    {
        $hlmsCourseItems = $cart->hlmsCourseItems;

        return $this->collection($hlmsCourseItems, new CartItemTransformer($this->request), 'hlmsCourseItems');
    }

    public function includePayments(Cart $cart): Collection
    {
        $payments = $cart->payments->sortBy('due_date');

        return $this->collection($payments, new PaymentTransformer($this->request), 'payments');
    }

    public function addInstallmentPaidCount(Cart $cart): int
    {
        return $cart->payments->where('status', '=', PaymentStatus::PAID)->count();
    }

    public function addInstallmentUnpaidCount(Cart $cart): int
    {
        return $cart->payments->where('status', '=', PaymentStatus::UNPAID)->count();
    }

    public function addPaidProgressPercent(Cart $cart): float
    {
        $total     = $cart->payments->count();
        if (0 === $total) {
            return 0;
        }
        $paidCount = $this->addInstallmentPaidCount($cart);

        return floor(($paidCount / $total) * 100);
    }

    public function addIsExpired(Cart $cart): bool
    {
        return $cart->expires_at && $cart->expires_at->isPast();
    }
}
