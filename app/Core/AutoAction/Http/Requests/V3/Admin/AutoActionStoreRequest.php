<?php

namespace App\Core\AutoAction\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class AutoActionStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'created_by' => 'required',
		'event_id' => 'required',
	];*/
    }
}
