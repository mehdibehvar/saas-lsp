<?php

namespace App\Modules\SalesFlow\Cart\Validators;

use App\Core\General\Contracts\EntityValidator;

class ApplyCouponValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'coupon' => 'required|string|exists:salesflow_coupons,label'
        ];
    }

    public function attributes(): array
    {
        return ['coupon' => 'کدتخفیف'];
    }
}
