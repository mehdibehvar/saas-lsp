<?php

namespace App\Core\Comment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CommentUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'entity_id' => 'required',
		'entity_type' => 'required',
		'author_email' => 'required',
		'author_name' => 'required',
		'content' => 'required',
		'status' => 'required',
		'created_at' => 'required',
		'updated_at' => 'required',
	];*/
    }
}
