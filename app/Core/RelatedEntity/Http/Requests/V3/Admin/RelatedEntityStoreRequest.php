<?php

namespace App\Core\RelatedEntity\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class RelatedEntityStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'entity_type' => 'required',
		'entity_id' => 'required',
	];*/
    }
}
