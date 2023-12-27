<?php

namespace App\Modules\Organization\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class OrganizationUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'owner_id' => 'required',
		'max_discount_percent' => 'required',
		'slug' => 'required',
		'size' => 'required',
		'type' => 'required',
		'name_fa' => 'required',
		'name_en' => 'required',
		'description' => 'required',
	];*/
    }
}
