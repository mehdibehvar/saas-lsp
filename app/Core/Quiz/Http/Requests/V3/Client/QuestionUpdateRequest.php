<?php

namespace App\Core\Quiz\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class QuestionUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'quiz_id' => 'required',
		'max_point' => 'required',
		'is_survey' => 'required',
		'do_shared' => 'required',
	];*/
    }
}
