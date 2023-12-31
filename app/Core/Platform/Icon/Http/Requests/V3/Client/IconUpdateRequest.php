<?php

namespace App\Core\Platform\Icon\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class IconUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'code' => 'required',
		'class' => 'required',
		'use_count' => 'required',
	];*/
    }
}
