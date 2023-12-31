<?php

namespace App\Modules\LMS\Enrollment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CertificationUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'username' => 'required',
		'course_name' => 'required',
		'grade' => 'required',
		'hash' => 'required',
		'user_id' => 'required',
	];*/
    }
}
