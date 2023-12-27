<?php

namespace App\Core\Access\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class RoleStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'name_en' => 'required',
	];*/
    }
}
