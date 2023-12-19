<?php

namespace App\Modules\SalesFlow\Cart\Http\Requests\V3;

use Illuminate\Foundation\Http\FormRequest;

class CartUpdateRequest extends FormRequest
{
    public function rules()
    {
        return [];
        /**return [
		'id' => 'required',
		'user_id' => 'required',
		'coupon_id' => 'required',
		'total_price' => 'required',
		'final_price' => 'required',
		'items_count' => 'required',
		'status' => 'required',
		'source_device' => 'required',
		'ip' => 'required',
		'deleted_at' => 'required',
		'created_at' => 'required',
		'updated_at' => 'required',
	];*/
    }
}
