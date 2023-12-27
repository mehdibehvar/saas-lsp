<?php

namespace App\Modules\Gamification\Unit\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class UserUnitUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'type' => 'required',
		'unit_id' => 'required',
		'event_id' => 'required',
		'count' => 'required',
		'entity_type' => 'required',
		'entity_id' => 'required',
	];*/
    }
}
