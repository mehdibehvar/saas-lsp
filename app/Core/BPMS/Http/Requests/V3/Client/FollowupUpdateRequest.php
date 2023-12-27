<?php

namespace App\Core\BPMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class FollowupUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'task_id' => 'required',
		'type' => 'required',
	];*/
    }
}
