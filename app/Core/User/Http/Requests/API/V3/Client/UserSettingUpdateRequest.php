<?php

namespace App\Core\User\Http\Requests\API\V3\Client;

use App\Http\Requests\BaseRequest;

class UserSettingUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'meta_key' => 'required',
		'meta_value' => 'required',
		'type' => 'required',
	];*/
    }
}
