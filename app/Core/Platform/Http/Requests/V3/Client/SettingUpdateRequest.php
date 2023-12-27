<?php

namespace App\Core\Platform\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class SettingUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'module' => 'required',
		'type' => 'required',
		'key' => 'required',
		'hidden' => 'required',
		'created_at' => 'required',
		'updated_at' => 'required',
	];*/
    }
}
