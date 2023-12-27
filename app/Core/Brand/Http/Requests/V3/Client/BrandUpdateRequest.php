<?php

namespace App\Core\Brand\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class BrandUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'slug' => 'required',
		'name_fa' => 'required',
		'name_en' => 'required',
	];*/
    }
}
