<?php

namespace App\Modules\CMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class HookUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'slug' => 'required',
		'title_fa' => 'required',
		'title_en' => 'required',
		'description' => 'required',
		'file' => 'required',
		'banner' => 'required',
		'persona_ids' => 'required',
		'status' => 'required',
	];*/
    }
}
