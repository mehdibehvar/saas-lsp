<?php

namespace App\Core\Platform\EntitiesMap\Entities\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class EntitiesMapUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'table_name' => 'required',
		'namespace' => 'required',
	];*/
    }
}
