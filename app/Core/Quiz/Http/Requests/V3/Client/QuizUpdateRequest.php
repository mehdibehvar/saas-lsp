<?php

namespace App\Core\Quiz\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class QuizUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'created_by' => 'required',
		'entity_type' => 'required',
		'type' => 'required',
		'is_wrapper' => 'required',
		'is_active' => 'required',
		'passing_percent' => 'required',
	];*/
    }
}
