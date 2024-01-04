<?php

namespace App\Modules\CMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class HookDownloadUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'hook_id' => 'required',
		'new_user' => 'required',
		'count' => 'required',
	];*/
    }
}
