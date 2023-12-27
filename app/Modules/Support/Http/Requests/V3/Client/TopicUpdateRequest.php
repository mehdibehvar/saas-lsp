<?php

namespace App\Modules\Support\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class TopicUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'creator_id' => 'required',
		'section' => 'required',
		'hide_in_community' => 'required',
		'title' => 'required',
		'content' => 'required',
		'status' => 'required',
		'views' => 'required',
		'likes' => 'required',
		'reply_count' => 'required',
		'is_anonymous' => 'required',
	];*/
    }
}
