<?php

namespace App\Modules\Marketing\UtmLog\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class UtmLogUpdateRequest extends BaseRequest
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
