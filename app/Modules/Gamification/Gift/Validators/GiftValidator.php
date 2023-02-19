<?php

namespace App\Modules\Gamification\Gift\Validators;

use App\Modules\Gamification\Gift\Enums\GiftAccessMode;
use App\Modules\Gamification\Gift\Enums\GiftType;
use App\Core\General\Contracts\EntityValidator;

class GiftValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'organization_id' => 'required|exists:organizations,id',
            'title' => 'required|string|max:1024',
            'description' => 'required|string',
            'gift_type' => 'required|in:'.GiftType::PHYSICAL->value.','.GiftType::PRODUCT->value.','
                .GiftType::PRODUCT_CHAPTER->value.','.GiftType::PRODUCT_ITEM->value.','.GiftType::COUPON->value.','
                .GiftType::CONSULT->value.','.GiftType::CASH->value,
            'access_mode' => 'required|in:'.GiftAccessMode::ORGANIZATION->value.','.GiftAccessMode::PUBLIC->value,
            'price_value' => 'nullable|numeric',
            'is_active' => 'nullable|in:on',

            'gift_meta' => 'nullable|array',
        ];
    }
}
