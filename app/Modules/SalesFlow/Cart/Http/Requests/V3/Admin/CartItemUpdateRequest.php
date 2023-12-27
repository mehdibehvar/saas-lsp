<?php

namespace App\Modules\SalesFlow\Cart\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class CartItemUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'cart_id' => 'required',
		'price' => 'required',
		'final_price' => 'required',
		'quantity' => 'required',
	];*/
    }
}
