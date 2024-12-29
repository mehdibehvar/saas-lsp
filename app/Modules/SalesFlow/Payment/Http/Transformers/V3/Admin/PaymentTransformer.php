<?php

namespace App\Modules\SalesFlow\Payment\Http\Transformers\V3\Admin;

use App\Core\BPMS\Http\Transformers\V3\Admin\TaskTransformer;
use App\Core\Comment\Http\Transformers\V3\Admin\CommentTransformer;
use App\Modules\Accounting\Http\Transformers\V3\Admin\AccountingDocumentTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Admin\CartTransformer;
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
        'comments',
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

    public function includeComments(Payment $payment): Collection
    {
        $comments = $payment->comments;

        return $this->collection($comments, new CommentTransformer($this->request), 'comments');
    }
}
