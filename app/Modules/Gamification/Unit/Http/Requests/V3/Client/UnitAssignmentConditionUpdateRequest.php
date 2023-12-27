<?php

namespace App\Modules\Gamification\Unit\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class UnitAssignmentConditionUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'unit_id' => 'required',
		'event_id' => 'required',
	];*/
    }
}
