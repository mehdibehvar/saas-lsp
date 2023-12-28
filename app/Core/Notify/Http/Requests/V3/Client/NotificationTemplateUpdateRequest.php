<?php

namespace App\Core\Notify\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class NotificationTemplateUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'name' => 'required',
		'type' => 'required',
		'vars' => 'required',
	];*/
    }
}
