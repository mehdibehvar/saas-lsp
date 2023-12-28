<?php

namespace App\Modules\OKB\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class OKBReplyUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'replier_id' => 'required',
		'okb_topic_id' => 'required',
		'content' => 'required',
		'likes' => 'required',
	];*/
    }
}
