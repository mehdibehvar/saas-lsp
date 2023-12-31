<?php

namespace App\Core\Quiz\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AnswerLogUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'answer_id' => 'required',
		'answer' => 'required',
		'status' => 'required',
	];*/
    }
}
