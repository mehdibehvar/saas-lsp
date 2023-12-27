<?php

namespace App\Modules\Survey\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class SurveyUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'type' => 'required',
		'slug' => 'required',
		'title' => 'required',
		'content' => 'required',
		'status' => 'required',
		'show_type' => 'required',
		'required_login' => 'required',
		'auto_correct' => 'required',
		'is_one_time_submission' => 'required',
	];*/
    }
}
