<?php

namespace App\Core\Brand\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class BrandContactInfoUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'type' => 'required',
		'title' => 'required',
		'order' => 'required',
		'brand_id' => 'required',
	];*/
    }
}
