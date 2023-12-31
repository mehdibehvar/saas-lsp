<?php

namespace App\Modules\SalesFlow\Cart\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CouponUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'creator_id' => 'required',
		'label' => 'required',
		'type' => 'required',
		'value' => 'required',
		'capacity' => 'required',
		'available_count' => 'required',
		'is_grouped' => 'required',
		'limit_per_user' => 'required',
		'apply_separately_to_all' => 'required',
	];*/
    }
}
