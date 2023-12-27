<?php

namespace App\Modules\HLMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class UserSectionUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'section_id' => 'required',
		'course_id' => 'required',
	];*/
    }
}
