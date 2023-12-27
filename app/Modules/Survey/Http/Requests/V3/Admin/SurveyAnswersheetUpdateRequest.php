<?php

namespace App\Modules\Survey\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class SurveyAnswersheetUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'survey_id' => 'required',
		'answers' => 'required',
		'status' => 'required',
	];*/
    }
}
