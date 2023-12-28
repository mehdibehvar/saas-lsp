<?php

namespace App\Modules\LMS\Assessment\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class InterviewAnswerSheetUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
	];*/
    }
}
