<?php

namespace App\Modules\SalesFlow\Cart\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AdditiveUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'cart_item_id' => 'required',
		'data' => 'required',
	];*/
    }
}
