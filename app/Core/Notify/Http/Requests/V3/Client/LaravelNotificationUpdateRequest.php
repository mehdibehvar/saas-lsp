<?php

namespace App\Core\Notify\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class LaravelNotificationUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'type' => 'required',
		'notifiable_type' => 'required',
		'notifiable_id' => 'required',
		'data' => 'required',
	];*/
    }
}
