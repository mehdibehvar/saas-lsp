<?php

namespace App\Modules\Support\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CommunityUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'slug' => 'required',
		'name_en' => 'required',
		'name_fa' => 'required',
		'is_active' => 'required',
	];*/
    }
}
