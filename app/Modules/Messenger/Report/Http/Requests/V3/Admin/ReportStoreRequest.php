<?php

namespace App\Modules\Messenger\Report\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class ReportStoreRequest extends BaseRequest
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
