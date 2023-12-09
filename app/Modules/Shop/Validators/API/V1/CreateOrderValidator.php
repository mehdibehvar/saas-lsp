<?php

namespace App\Modules\Shop\Validators\API\V1;

use App\Core\General\Contracts\EntityValidator;

class CreateOrderValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'cart_id'=> 'required|exists:salesflow_carts,id',
            'payment_id'=> 'required|exists:salesflow_payments,id',
            'pay_amount'=> 'required|numeric',
            'address'=> 'required|array',
            'payload'=> 'nullable|array'
        ];
    }
}
