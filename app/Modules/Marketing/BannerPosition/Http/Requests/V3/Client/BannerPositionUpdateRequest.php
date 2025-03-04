<?php

namespace App\Modules\Marketing\BannerPosition\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class BannerPositionUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'slug' => 'required',
		'container' => 'required',
		'banner_type' => 'required',
		'name_fa' => 'required',
		'name_en' => 'required',
	];*/
    }
}
