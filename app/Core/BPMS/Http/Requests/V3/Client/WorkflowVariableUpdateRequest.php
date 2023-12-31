<?php

namespace App\Core\BPMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class WorkflowVariableUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'workflow_id' => 'required',
		'name_en' => 'required',
		'name_fa' => 'required',
		'validation' => 'required',
		'type' => 'required',
		'is_key' => 'required',
		'display_in_client_form' => 'required',
	];*/
    }
}
