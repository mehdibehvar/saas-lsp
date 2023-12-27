<?php

namespace App\Modules\LMS\Assessment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class FormFieldUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'item_id' => 'required',
		'type' => 'required',
		'name' => 'required',
		'title' => 'required',
	];*/
    }
}
