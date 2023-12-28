<?php

namespace App\Core\Language\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class LanguageUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'key' => 'required',
		'name' => 'required',
		'status' => 'required',
	];*/
    }
}
