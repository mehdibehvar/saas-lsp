<?php

namespace App\Modules\Shop\Validators\API\V1;

use App\Core\Attribute\Enums\AttributeEntity;
use App\Core\Attribute\Enums\AttributeType;
use App\Core\General\Contracts\EntityValidator;
use App\Modules\Shop\Enums\ProductStatus;
use Illuminate\Validation\Rule;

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
