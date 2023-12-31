<?php

namespace App\Modules\CMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class PostUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'slug' => 'required',
		'type' => 'required',
		'creator_id' => 'required',
		'author_id' => 'required',
		'title' => 'required',
		'status' => 'required',
		'created_at' => 'required',
		'updated_at' => 'required',
	];*/
    }
}
