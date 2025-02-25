<?php

namespace App\Modules\Marketing\BannerPosition\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class BannerPositionSlidesUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'promotion_position_id' => 'required',
		'is_active' => 'required',
	];*/
    }
}
