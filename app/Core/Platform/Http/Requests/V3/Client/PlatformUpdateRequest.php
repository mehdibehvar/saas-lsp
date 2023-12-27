<?php

namespace App\Core\Platform\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class PlatformUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'type' => 'required',
		'slug' => 'required',
		'name_en' => 'required',
		'name_fa' => 'required',
		'namespace' => 'required',
		'is_active' => 'required',
		'is_expanded' => 'required',
		'created_at' => 'required',
		'updated_at' => 'required',
	];*/
    }
}
