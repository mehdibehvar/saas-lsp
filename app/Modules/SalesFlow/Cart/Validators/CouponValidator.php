<?php

namespace App\Modules\SalesFlow\Cart\Validators;

use App\Core\General\Contracts\EntityValidator;

class CouponValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'creator_id' => '',
            'applicable_users' => '',
            'label' => '',
            'type' => '',
            'value' => '',
            'capacity' => '',
            'available_count' => '',
            'min_cart_price' => '',
            'expires_at' => '',
            'is_grouped' => '',
            'applicable_entities' => '',
            'must_have_entities' => '',
        ];
    }
}
