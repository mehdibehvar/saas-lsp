<?php

namespace App\Core\ActionLog\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ActionLogUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'entity_type' => 'required',
		'entity_id' => 'required',
		'action' => 'required',
	];*/
    }
}
