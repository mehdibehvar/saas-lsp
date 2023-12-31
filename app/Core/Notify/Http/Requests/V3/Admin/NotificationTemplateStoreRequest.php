<?php

namespace App\Core\Notify\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class NotificationTemplateStoreRequest extends BaseRequest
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
