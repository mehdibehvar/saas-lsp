<?php

namespace App\Core\Quiz\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AnswerUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'quiz_id' => 'required',
		'answersheet_id' => 'required',
		'question_id' => 'required',
		'answer' => 'required',
		'status' => 'required',
	];*/
    }
}
