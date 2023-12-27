<?php

namespace App\Modules\LMS\Assessment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class QuestionUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'question' => 'required',
		'options' => 'required',
		'difficulty_level' => 'required',
		'is_active' => 'required',
	];*/
    }
}
