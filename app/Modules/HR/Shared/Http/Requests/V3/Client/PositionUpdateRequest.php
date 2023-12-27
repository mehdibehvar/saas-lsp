<?php

namespace App\Modules\HR\Shared\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class PositionUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'name_fa' => 'required',
		'name_en' => 'required',
		'is_hiring' => 'required',
		'hidden' => 'required',
		'meta' => 'required',
		'roles' => 'required',
	];*/
    }
}
