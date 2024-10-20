<?php

namespace App\Core\User\Http\Requests\API\V3\Client;

use App\Http\Requests\BaseRequest;

class UserUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'slug' => 'required',
		'is_blocked' => 'required',
		'funnel_status' => 'required',
		'wallet_balance' => 'required',
		'payment_count' => 'required',
		'payment_sum' => 'required',
		'payment_avg' => 'required',
	];*/
    }
}
