<?php

namespace App\Modules\Survey\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class SurveyAnswersheetStoreRequest extends BaseRequest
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
