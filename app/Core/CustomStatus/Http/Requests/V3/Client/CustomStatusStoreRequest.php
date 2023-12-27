<?php

namespace App\Core\CustomStatus\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CustomStatusStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'entity_type' => 'required',
		'name_en' => 'required',
		'position' => 'required',
	];*/
    }
}
