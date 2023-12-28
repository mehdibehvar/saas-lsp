<?php

namespace App\Modules\LMS\Product\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ProductItemUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'product_id' => 'required',
		'type' => 'required',
		'title' => 'required',
		'is_demo' => 'required',
		'is_wrapper' => 'required',
		'order' => 'required',
		'creator_id' => 'required',
	];*/
    }
}
