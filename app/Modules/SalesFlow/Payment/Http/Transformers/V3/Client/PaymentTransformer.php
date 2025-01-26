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

namespace App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client;

use App\Core\BPMS\Http\Transformers\V3\Client\TaskTransformer;
use App\Modules\Accounting\Http\Transformers\V3\Client\AccountingDocumentTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartTransformer;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class PaymentTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'cart',
        'gateway',
        'documents',
        'tasks',
    ];

    protected array $additionalFields = [
        'payment_link',
    ];

    public function includeCart(Payment $payment): Item
    {
        $cart = $payment->cart;

        return $this->item($cart, new CartTransformer($this->request), 'cart');
    }

    public function includeGateway(Payment $payment): Item
    {
        $gateway = $payment->gateway;

        return $this->item($gateway, new GatewayTransformer($this->request), 'gateway');
    }

    public function includeDocuments(Payment $payment): Collection
    {
        $documents = $payment->documents;

        return $this->collection($documents, new AccountingDocumentTransformer($this->request), 'documents');
    }

    public function includeTasks(Payment $payment): Collection
    {
        $tasks = $payment->tasks;

        return $this->collection($tasks, new TaskTransformer($this->request), 'tasks');
    }

    public function addPaymentLink(Payment $payment): ?string
    {
        return $payment->payment_link;
    }
}
