<?php

namespace App\Modules\LMS\Product\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CareerPathUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'slug' => 'required',
		'name_fa' => 'required',
		'name_en' => 'required',
		'days_to_complete' => 'required',
		'created_by' => 'required',
	];*/
    }
}
