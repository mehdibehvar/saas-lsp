<?php

namespace App\Modules\SalesFlow\Cart\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CartUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'items_count' => 'required',
		'status' => 'required',
		'source_device' => 'required',
		'ip' => 'required',
	];*/
    }
}
