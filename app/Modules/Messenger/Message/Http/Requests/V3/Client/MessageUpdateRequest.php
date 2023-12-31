<?php

namespace App\Modules\Messenger\Message\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class MessageUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'conversation_id' => 'required',
		'type' => 'required',
		'content' => 'required',
		'reply_count' => 'required',
	];*/
    }
}
