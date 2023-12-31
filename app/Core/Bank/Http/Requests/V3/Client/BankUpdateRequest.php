<?php

namespace App\Core\Bank\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class BankUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
	];*/
    }
}
