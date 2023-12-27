<?php

namespace App\Modules\LMS\Assessment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AssessmentUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'subscription_id' => 'required',
		'product_id' => 'required',
		'type' => 'required',
		'step' => 'required',
	];*/
    }
}
