<?php

namespace App\Modules\Gamification\Gift\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class UserGiftUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'gift_id' => 'required',
	];*/
    }
}
