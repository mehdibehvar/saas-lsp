<?php

namespace App\Modules\Gamification\Gift\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class GiftUnlockConditionUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'gift_id' => 'required',
		'event_id' => 'required',
		'title' => 'required',
		'user_id_column' => 'required',
	];*/
    }
}
