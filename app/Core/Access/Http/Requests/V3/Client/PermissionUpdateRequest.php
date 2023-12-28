<?php

namespace App\Core\Access\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class PermissionUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'name_en' => 'required',
		'name_fa' => 'required',
	];*/
    }
}
