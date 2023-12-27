<?php

namespace App\Core\Authentication\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class TemporaryCodeUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'code' => 'required',
		'type' => 'required',
		'value' => 'required',
		'expires_at' => 'required',
	];*/
    }
}
