<?php

namespace App\Modules\Gamification\Gift\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class GiftUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'title' => 'required',
		'price_value' => 'required',
		'access_mode' => 'required',
		'gift_type' => 'required',
		'is_active' => 'required',
	];*/
    }
}
