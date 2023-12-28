<?php

namespace App\Core\BPMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class TaskUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'current_state_position' => 'required',
		'priority' => 'required',
	];*/
    }
}
