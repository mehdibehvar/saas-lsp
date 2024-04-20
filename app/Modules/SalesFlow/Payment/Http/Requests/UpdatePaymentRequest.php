<?php

namespace App\Modules\SalesFlow\Payment\Http\Requests;

use App\Http\Requests\BaseRequest;

class UpdatePaymentRequest extends BaseRequest
{
    public function rules(): array
    {
        /** @var \App\Modules\SalesFlow\Payment\Entities\Payment $payment*/
        $payment = request()->route('payment');
        $max = $payment->amount - 1;

        return [
            'amount' => "required|numeric|max:{$max}",
        ];
    }
}
