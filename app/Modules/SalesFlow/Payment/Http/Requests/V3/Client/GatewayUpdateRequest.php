<?php

namespace App\Modules\SalesFlow\Payment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class GatewayUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'driver' => 'required',
		'auth_info' => 'required',
	];*/
    }
}
