<?php

namespace App\Core\Notify\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class NotificationUserUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'notification_id' => 'required',
		'user_id' => 'required',
		'status' => 'required',
		'try_count' => 'required',
	];*/
    }
}
