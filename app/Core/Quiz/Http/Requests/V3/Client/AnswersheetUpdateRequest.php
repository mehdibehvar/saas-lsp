<?php

namespace App\Core\Quiz\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AnswersheetUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'quiz_id' => 'required',
		'user_id' => 'required',
		'status' => 'required',
		'is_time_up' => 'required',
	];*/
    }
}
