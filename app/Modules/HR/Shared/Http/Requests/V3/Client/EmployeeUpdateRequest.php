<?php

namespace App\Modules\HR\Shared\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class EmployeeUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'full_name' => 'required',
		'salary' => 'required',
		'contract_type' => 'required',
		'status' => 'required',
		'position_id' => 'required',
		'user_id' => 'required',
	];*/
    }
}
