<?php

namespace App\Modules\Survey\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class SurveyOptionUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'survey_id' => 'required',
		'survey_item_id' => 'required',
		'title' => 'required',
	];*/
    }
}
