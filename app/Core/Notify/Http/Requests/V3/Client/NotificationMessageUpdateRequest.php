<?php

namespace App\Core\Notify\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class NotificationMessageUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'event_id' => 'required',
		'title' => 'required',
		'user_id_column' => 'required',
		'is_active' => 'required',
	];*/
    }
}
