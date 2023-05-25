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
            'organization_id' => 'required|exists:org_organizations,id',
            'title' => 'required|string|max:1024',
            'description' => 'nullable|string',
            'gift_type' => 'required|in:'.implode(',', array_column(GiftType::cases(), 'value')),
            'access_mode' => 'required|in:'.implode(',', array_column(GiftAccessMode::cases(), 'value')),
            'price_value' => 'nullable|numeric',
            'is_active' => 'nullable|in:on',
            'gift_meta' => 'nullable|array',
        ];
    }
}
