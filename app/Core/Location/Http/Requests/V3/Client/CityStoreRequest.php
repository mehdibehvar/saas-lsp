<?php

namespace App\Core\Location\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CityStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'name' => 'required',
	];*/
    }
}
