<?php

namespace App\Modules\Marketing\Banner\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class BannerUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'slug' => 'required',
		'title' => 'required',
		'image' => 'required',
		'url' => 'required',
		'width' => 'required',
		'height' => 'required',
		'is_active' => 'required',
		'starts_at' => 'required',
		'ends_at' => 'required',
	];*/
    }
}
