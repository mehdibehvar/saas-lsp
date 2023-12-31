<?php

namespace App\Modules\OKB\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class OKBTopicUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'creator_id' => 'required',
		'super_type_id' => 'required',
		'title' => 'required',
		'content' => 'required',
		'is_public' => 'required',
		'views' => 'required',
		'likes' => 'required',
	];*/
    }
}
