<?php

namespace App\Core\BPMS\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class FailureReasonUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'workflow_id' => 'required',
		'reason' => 'required',
	];*/
    }
}
