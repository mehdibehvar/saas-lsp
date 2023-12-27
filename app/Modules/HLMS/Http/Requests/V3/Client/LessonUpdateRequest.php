<?php

namespace App\Modules\HLMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class LessonUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'created_by' => 'required',
		'module_id' => 'required',
		'name_fa' => 'required',
		'name_en' => 'required',
		'order' => 'required',
		'is_active' => 'required',
		'is_published' => 'required',
	];*/
    }
}
