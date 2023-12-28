<?php

namespace App\Modules\SalesFlow\Cart\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class AdditiveStoreRequest extends BaseRequest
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
