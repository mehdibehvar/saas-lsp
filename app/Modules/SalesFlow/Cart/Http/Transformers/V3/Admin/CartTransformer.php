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

namespace App\Modules\SalesFlow\Cart\Http\Transformers\V3\Admin;

use App\Core\Comment\Http\Transformers\V3\Admin\CommentTransformer;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Admin\PaymentTransformer;
use App\Transformers\BaseTransformer;
use App\Transformers\DateTimeTransformer;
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
        'payments',
        'comment',
        'checkedBy',
    ];

    protected array $additionalFields = [
        'is_expired',
    ];

    protected array $fieldsTransformer = [
        'final_price' => PriceTransformer::class,
        'total_price' => PriceTransformer::class,
        'checked_at'  => DateTimeTransformer::class,
    ];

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

    public function includePayments(Cart $cart): Collection
    {
        $payments = $cart->payments;

        return $this->collection($payments, new PaymentTransformer($this->request), 'payments');
    }

    public function includeComment(Cart $cart): Item
    {
        $comment = $cart->comment;

        return $this->item($comment, new CommentTransformer($this->request), 'comment');
    }

    public function includeCheckedBy(Cart $cart): Item
    {
        $checkedBy = $cart->checkedBy;

        return $this->item($checkedBy, new UserTransformer($this->request), 'checkedBy');
    }

    public function addIsExpired(Cart $cart): bool
    {
        return $cart->expires_at && $cart->expires_at->isPast();
    }
}
