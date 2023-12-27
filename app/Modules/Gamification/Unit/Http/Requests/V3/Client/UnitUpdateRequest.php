<?php

namespace App\Modules\Gamification\Unit\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class UnitUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'type' => 'required',
		'name_en' => 'required',
		'name_fa' => 'required',
		'price' => 'required',
		'is_buyable' => 'required',
		'is_cashable' => 'required',
		'is_active' => 'required',
	];*/
    }
}
