<?php

namespace App\Modules\LMS\Product\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ProductUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'type' => 'required',
		'age_range' => 'required',
		'support_type' => 'required',
		'slug' => 'required',
		'title' => 'required',
		'starts_at' => 'required',
		'category_id' => 'required',
		'pre_reqs' => 'required',
		'tags' => 'required',
		'estimated_time' => 'required',
		'price' => 'required',
		'max_discount_percent' => 'required',
		'status' => 'required',
		'is_on_sale' => 'required',
		'required_interview' => 'required',
		'use_streaming' => 'required',
		'creator_id' => 'required',
	];*/
    }
}
