<?php

namespace App\Core\User\Http\Requests\API\V3\Client;

use App\Http\Requests\BaseRequest;

class UserRequestUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'type' => 'required',
		'user_id' => 'required',
		'status' => 'required',
	];*/
    }
}
