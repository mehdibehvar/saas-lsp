<?php

namespace App\Modules\Support\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ReplyUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'replier_id' => 'required',
		'topic_id' => 'required',
		'content' => 'required',
		'is_verified' => 'required',
		'likes' => 'required',
	];*/
    }
}
