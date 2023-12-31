<?php

namespace App\Modules\LMS\Product\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CareerPathItemUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'career_path_id' => 'required',
		'item_type' => 'required',
		'item_id' => 'required',
		'ord' => 'required',
	];*/
    }
}
