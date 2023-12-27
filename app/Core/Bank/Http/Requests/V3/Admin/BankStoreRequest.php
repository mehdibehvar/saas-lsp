<?php

namespace App\Core\Bank\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class BankStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
	];*/
    }
}
