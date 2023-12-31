<?php

namespace App\Modules\Calendar\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class OccasionUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'type' => 'required',
		'days_before_notification' => 'required',
		'date' => 'required',
	];*/
    }
}
