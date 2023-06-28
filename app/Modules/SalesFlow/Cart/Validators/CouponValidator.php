<?php

namespace App\Modules\SalesFlow\Cart\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\SalesFlow\Cart\Enums\CouponType;

class CouponValidator extends EntityValidator
{
    public function rules(): array
    {
        $coupon = request()->route('coupon');

        return [
            'applicable_users' => 'nullable|array',
            'applicable_users.*' => 'numeric|exists:users,id',
            'applicable_entities' => 'nullable|array',
            'applicable_products.lms_products.*' => 'numeric|exists:lms_products ,id',
            'must_have_entities' => 'nullable|array',
            'must_have_products.lms_products.*' => 'numeric|exists:lms_products ,id',
            'label' => 'required|max:50|unique:salesflow_coupons,label,'.($coupon->id ?? null),
            'type' => 'required|in:'.implode(',', array_column(CouponType::cases(), 'value')),
            'value' => 'required|numeric',
            'capacity' => 'required|numeric',
            'min_cart_price' => 'nullable|numeric',
            'expires_at' => 'nullable',
            'is_grouped' => 'nullable|in:on',
            'apply_separately_to_all' => 'nullable|in:on',
        ];
    }
}
