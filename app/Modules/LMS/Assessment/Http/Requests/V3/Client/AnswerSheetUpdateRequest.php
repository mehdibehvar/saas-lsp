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
		'kata_id' => 'required',
		'user_id' => 'required',
		'xp' => 'required',
		'status' => 'required',
		'started_at' => 'required',
	];*/
    }
}
