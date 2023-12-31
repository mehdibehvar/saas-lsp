<?php

namespace App\Core\SuperType\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class SuperTypeUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'creator_id' => 'required',
		'entity_type' => 'required',
		'name_en' => 'required',
	];*/
    }
}
