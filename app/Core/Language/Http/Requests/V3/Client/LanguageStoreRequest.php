<?php

namespace App\Core\Language\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class LanguageStoreRequest extends BaseRequest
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
