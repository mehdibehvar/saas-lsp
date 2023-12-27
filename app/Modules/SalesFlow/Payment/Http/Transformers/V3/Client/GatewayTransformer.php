<?php

namespace App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client\PaymentTransformer;

class GatewayTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'payments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'driver',
		'auth_info',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'driver',
		'auth_info',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'driver',
		'auth_info',
	];*/

    public function includePayments(Gateway $gateway): Collection
    {
        $payments = $gateway->payments;

        return $this->collection($payments, new PaymentTransformer($this->request), 'payments');
    }

}
