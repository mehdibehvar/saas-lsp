<?php

namespace App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartTransformer;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client\GatewayTransformer;
use App\Modules\Accounting\Http\Transformers\V3\Client\AccountingDocumentTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\TaskTransformer;

class PaymentTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'cart',
		'gateway',
		'documents',
		'tasks',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'cart_id',
		'gateway_id',
		'amount',
		'source_device',
		'ip',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'cart_id',
		'gateway_id',
		'amount',
		'source_device',
		'ip',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'cart_id',
		'gateway_id',
		'amount',
		'source_device',
		'ip',
	];*/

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

}
