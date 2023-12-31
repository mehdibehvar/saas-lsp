<?php

namespace App\Core\Attribute\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AttributeValueStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'attribute_id' => 'required',
		'value_fa' => 'required',
	];*/
    }
}
