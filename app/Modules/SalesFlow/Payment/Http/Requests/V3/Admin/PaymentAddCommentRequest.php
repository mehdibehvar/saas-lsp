<?php

namespace App\Modules\SalesFlow\Payment\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class PaymentAddCommentRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'comment' => ['required', 'string'],
            'unique_id' => ['nullable']
        ];
    }
}
