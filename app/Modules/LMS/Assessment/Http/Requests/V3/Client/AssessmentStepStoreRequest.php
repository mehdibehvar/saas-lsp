<?php

namespace App\Modules\LMS\Assessment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AssessmentStepStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'assessment_id' => 'required',
		'passed' => 'required',
		'tries' => 'required',
	];*/
    }
}
