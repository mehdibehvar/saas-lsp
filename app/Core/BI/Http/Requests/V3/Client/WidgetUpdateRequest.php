<?php

namespace App\Core\BI\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class WidgetUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'slug' => 'required',
		'title' => 'required',
		'required_modules' => 'required',
		'order' => 'required',
		'is_active' => 'required',
	];*/
    }
}
