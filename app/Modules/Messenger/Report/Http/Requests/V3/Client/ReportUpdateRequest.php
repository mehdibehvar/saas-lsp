<?php

namespace App\Modules\Messenger\Report\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ReportUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'reportable_type' => 'required',
		'reportable_id' => 'required',
	];*/
    }
}
