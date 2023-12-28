<?php

namespace App\Modules\LMS\Faculty\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class FacultyUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'type' => 'required',
		'status' => 'required',
	];*/
    }
}
