<?php

namespace App\Core\BPMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class WorkflowStateUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'workflow_id' => 'required',
		'position' => 'required',
		'name_en' => 'required',
		'name_fa' => 'required',
		'is_active' => 'required',
		'order' => 'required',
	];*/
    }
}
