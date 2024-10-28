<?php

namespace App\Modules\LMS\Product\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ProductItemNavigateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'keys' => 'required|array',
        ];
    }
}
