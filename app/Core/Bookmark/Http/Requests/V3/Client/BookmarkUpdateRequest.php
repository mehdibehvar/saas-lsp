<?php

namespace App\Core\Bookmark\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class BookmarkUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'entity_type' => 'required',
		'entity_id' => 'required',
		'ip' => 'required',
	];*/
    }
}
