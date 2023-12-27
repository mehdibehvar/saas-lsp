<?php

namespace App\Core\BPMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class WorkflowUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'created_by' => 'required',
		'type' => 'required',
		'name_en' => 'required',
		'name_fa' => 'required',
		'is_default' => 'required',
		'prevent_duplicates' => 'required',
		'merge_finals_in_one_column' => 'required',
	];*/
    }
}
