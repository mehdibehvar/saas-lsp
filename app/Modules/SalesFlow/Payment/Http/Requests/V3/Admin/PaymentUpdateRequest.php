<?php

namespace App\Modules\SalesFlow\Payment\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class PaymentUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'status' => ['nullable', 'in:1'],
            'comment' => ['required', 'string'],
            'unique_id' => ['nullable']
        ];
    }
}
