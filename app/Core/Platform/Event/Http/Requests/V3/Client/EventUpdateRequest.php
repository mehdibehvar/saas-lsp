<?php

namespace App\Core\Platform\Event\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class EventUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'module' => 'required',
		'interface' => 'required',
		'event' => 'required',
		'name_en' => 'required',
		'name_fa' => 'required',
	];*/
    }
}
