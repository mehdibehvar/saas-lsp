<?php

namespace App\Modules\Shop\Http\Requests\API\V3\Client;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreOrderRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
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
