<?php

namespace App\Core\Notify\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class NotificationUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'notification_template_id' => 'required',
		'title' => 'required',
		'type' => 'required',
		'message' => 'required',
		'status' => 'required',
		'visibility' => 'required',
		'success_count' => 'required',
		'failed_count' => 'required',
		'last_try_time' => 'required',
		'max_try_count' => 'required',
	];*/
    }
}
