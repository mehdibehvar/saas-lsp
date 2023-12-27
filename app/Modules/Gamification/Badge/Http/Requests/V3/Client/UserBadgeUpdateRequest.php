<?php

namespace App\Modules\Gamification\Badge\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class UserBadgeUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
	];*/
    }
}
