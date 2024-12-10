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

namespace App\Modules\SalesFlow\Cart\Http\Transformers\V3\Admin;

use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Admin\PaymentTransformer;
use App\Transformers\BaseTransformer;
use App\Transformers\PriceTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class CartTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'user',
        'creator',
        'coupon',
        'items',
        'shopProductItems',
        'lmsProductItems',
        'hlmsCourseItems',
        'payments',
    ];

    protected array $fieldsTransformer = [
        'final_price' => PriceTransformer::class,
        'total_price' => PriceTransformer::class,
    ];

    /** You can un-comment fields that want never present:
     * 'ip',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'ip',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'ip',
     * ];*/
    public function includeUser(Cart $cart): Item
    {
        $user = $cart->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

    public function includeCreator(Cart $cart): Item
    {
        $creator = $cart->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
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
        $payments = $cart->payments;

        return $this->collection($payments, new PaymentTransformer($this->request), 'payments');
    }
}
