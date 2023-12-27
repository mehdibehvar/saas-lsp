<?php

namespace App\Core\Notify\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class UserTelegramUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'chat_id' => 'required',
		'mobile' => 'required',
		'username' => 'required',
	];*/
    }
}
