<?php

namespace App\Core\Location\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class AddressUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'receiver_name' => 'required',
		'is_verified' => 'required',
	];*/
    }
}
