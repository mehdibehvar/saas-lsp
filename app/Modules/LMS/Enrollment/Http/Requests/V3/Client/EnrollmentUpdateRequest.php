<?php

namespace App\Modules\LMS\Enrollment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class EnrollmentUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'entity_type' => 'required',
		'entity_id' => 'required',
		'is_active' => 'required',
	];*/
    }
}
