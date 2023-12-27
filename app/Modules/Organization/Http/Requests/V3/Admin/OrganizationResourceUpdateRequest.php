<?php

namespace App\Modules\Organization\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class OrganizationResourceUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'organization_id' => 'required',
		'entity_type' => 'required',
		'entity_id' => 'required',
	];*/
    }
}
