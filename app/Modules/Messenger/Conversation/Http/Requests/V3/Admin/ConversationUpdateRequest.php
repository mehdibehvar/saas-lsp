<?php

namespace App\Modules\Messenger\Conversation\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class ConversationUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'name' => 'required',
		'type' => 'required',
	];*/
    }
}
