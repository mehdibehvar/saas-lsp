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
		'product_item_id' => 'required',
		'product_id' => 'required',
		'questions' => 'required',
		'answer_time' => 'required',
		'is_active' => 'required',
		'created_by' => 'required',
	];*/
    }
}
