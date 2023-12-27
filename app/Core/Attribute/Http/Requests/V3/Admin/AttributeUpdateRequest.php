<?php

namespace App\Core\Attribute\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class AttributeUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'name_fa' => 'required',
		'is_filterable' => 'required',
		'is_active' => 'required',
		'is_important' => 'required',
		'is_effective_in_price' => 'required',
	];*/
    }
}
