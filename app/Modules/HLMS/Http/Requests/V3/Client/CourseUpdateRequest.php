<?php

namespace App\Modules\HLMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CourseUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'created_by' => 'required',
		'slug' => 'required',
		'name_en' => 'required',
		'name_fa' => 'required',
		'price' => 'required',
		'status' => 'required',
		'is_sequential' => 'required',
	];*/
    }
}
