<?php

namespace App\Modules\Gamification\Badge\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class BadgeUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'name_en' => 'required',
		'name_fa' => 'required',
		'icon_url' => 'required',
		'is_active' => 'required',
		'badge_group' => 'required',
		'order_in_group' => 'required',
	];*/
    }
}
