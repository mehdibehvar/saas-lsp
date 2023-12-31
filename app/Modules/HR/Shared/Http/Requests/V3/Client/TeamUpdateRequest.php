<?php

namespace App\Modules\HR\Shared\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class TeamUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'name_fa' => 'required',
		'name_en' => 'required',
		'manger_id' => 'required',
	];*/
    }
}
