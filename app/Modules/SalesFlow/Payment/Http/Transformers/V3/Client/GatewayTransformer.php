<?php

namespace App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client;

use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;

class GatewayTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'payments',
    ];

    /** You can un-comment fields that want never present: */
    protected array $hiddenFieldsInTransformMany = [
        'is_active',
        'deleted_at',
        'updated_at',
        'created_at',
    ];

    /** You can un-comment fields that want never present: */
    protected array $hiddenFieldsInTransformOne = [
        'is_active',
        'deleted_at',
        'updated_at',
        'created_at',
    ];

    /** You can un-comment fields that want never present: */
    protected array $blackListFields = [
        'driver',
        'auth_info',
    ];

    public function includePayments(Gateway $gateway): Collection
    {
        $payments = $gateway->payments;

        return $this->collection(
            $payments,
            new PaymentTransformer($this->request),
            'payments'
        );
    }

}
