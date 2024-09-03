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

namespace App\Modules\Shop\Http\Transformers\V3\Client;

use App\Core\CustomStatus\Http\Transformers\V3\Client\CustomStatusTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartTransformer;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client\PaymentTransformer;
use App\Modules\Shop\Entities\Order;
use App\Transformers\BaseTransformer;
use App\Transformers\PriceTransformer;
use League\Fractal\Resource\Item;

class OrderTransformer extends BaseTransformer
{
    protected array $fieldsTransformer = [
        'pay_amount' => PriceTransformer::class,
    ];

    protected array $availableIncludes = [
        'user',
    ];

    protected array $defaultIncludes = [
        'payment',
        'cart',
        'status',
    ];

    public function includePayment(Order $order): Item
    {
        return $this->item($order->payment, new PaymentTransformer($this->request));
    }

    public function includeCart(Order $order): Item
    {
        return $this->item($order->cart, new CartTransformer($this->request));
    }

    public function includeUser(Order $order): Item
    {
        return $this->item($order->user, new SafeUserTransformer($this->request));
    }

    public function includeStatus(Order $order): Item
    {
        return $this->item($order->status, new CustomStatusTransformer($this->request));
    }
}
