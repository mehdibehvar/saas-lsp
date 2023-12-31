<?php

namespace App\Core\User\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class ResumeStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'type' => 'required',
	];*/
    }
}
