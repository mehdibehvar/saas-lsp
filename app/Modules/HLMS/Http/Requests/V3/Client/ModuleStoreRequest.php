<?php

namespace App\Modules\HLMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ModuleStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'created_by' => 'required',
		'course_id' => 'required',
		'name_fa' => 'required',
		'name_en' => 'required',
		'order' => 'required',
		'is_active' => 'required',
	];*/
    }
}
