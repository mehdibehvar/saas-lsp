<?php

namespace App\Modules\LMS\Assessment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AnswerSheetUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'quiz_id' => 'required',
		'status' => 'required',
		'is_time_up' => 'required',
		'started_at' => 'required',
		'modified_at' => 'required',
	];*/
    }
}
