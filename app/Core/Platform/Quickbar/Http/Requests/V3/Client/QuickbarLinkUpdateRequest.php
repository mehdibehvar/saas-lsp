<?php

namespace App\Core\Platform\Quickbar\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class QuickbarLinkUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'icon_class' => 'required',
		'url' => 'required',
		'order' => 'required',
		'is_active' => 'required',
		'is_global' => 'required',
		'is_custom_link' => 'required',
		'is_external' => 'required',
	];*/
    }
}
