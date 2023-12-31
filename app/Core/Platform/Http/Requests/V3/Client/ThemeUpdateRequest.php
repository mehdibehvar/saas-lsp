<?php

namespace App\Core\Platform\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ThemeUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'created_by' => 'required',
		'mode' => 'required',
		'name_en' => 'required',
		'name_fa' => 'required',
		'variables' => 'required',
		'is_current' => 'required',
		'version' => 'required',
	];*/
    }
}
