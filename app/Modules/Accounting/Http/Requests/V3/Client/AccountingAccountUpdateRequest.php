<?php

namespace App\Modules\Accounting\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AccountingAccountUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'code' => 'required',
		'type' => 'required',
		'title' => 'required',
		'editable' => 'required',
	];*/
    }
}
