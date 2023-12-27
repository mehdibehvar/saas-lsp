<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class BannerContentUpdateRequest extends BaseRequest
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
