<?php

namespace App\Modules\SalesFlow\Payment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class PaymentUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'cart_id' => 'required',
		'gateway_id' => 'required',
		'amount' => 'required',
		'source_device' => 'required',
		'ip' => 'required',
	];*/
    }
}
