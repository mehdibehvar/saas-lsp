<?php

namespace App\Modules\Survey\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class SurveyItemUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'title' => 'required',
		'survey_id' => 'required',
		'type' => 'required',
		'score' => 'required',
	];*/
    }
}
