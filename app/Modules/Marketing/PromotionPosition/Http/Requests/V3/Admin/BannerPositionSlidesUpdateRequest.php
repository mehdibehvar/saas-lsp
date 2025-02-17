<?php

namespace App\Modules\Marketing\PromotionPosition\Http\Requests\V3\Admin;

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
