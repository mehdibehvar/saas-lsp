<?php

namespace App\Modules\Marketing\PageEditor\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class PageMetaHistoryUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'route_name' => 'required',
		'meta_key' => 'required',
		'meta_type' => 'required',
		'meta_value' => 'required',
		'created_by' => 'required',
	];*/
    }
}
