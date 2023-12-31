<?php

namespace App\Core\Location\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class CountryUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
	];*/
    }
}
