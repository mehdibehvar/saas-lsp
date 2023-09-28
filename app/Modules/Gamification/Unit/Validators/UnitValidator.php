<?php

namespace App\Modules\Gamification\Unit\Validators;

use App\Modules\Gamification\Unit\Enums\UnitType;
use App\Core\General\Contracts\EntityValidator;

class UnitValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => 'required|string|max:256',
            'type' => 'required|in:'.implode(',', array_column(UnitType::cases(), 'value')),
            'is_buyable' => 'required|in:0,1',
            'is_cashable' => 'required|in:0,1',
            'is_active' => 'nullable|in:on',
            'price' => 'required|numeric',
            'icon_image' => 'nullable',
            'icon_code' => 'nullable|string',
            // payload properties
            'payload' => 'required|array',
            'payload.title' => 'required|string|max:512',
            'payload.description' => 'nullable|string|max:4096',
            // roles
            'access_for' => 'required|array',
            'access_for.positions.*' => 'string|exists:hr_positions,name_en',
            // convert conditions
            'convert_conditions' => 'required|array',
            'convert_conditions.can_convert' => 'required|in:0,1',
            'convert_conditions.daily_limit' => 'nullable|numeric',
            'convert_conditions.types' => 'nullable|array',
            // transfer conditions
            'transfer_conditions.can_transfer' => 'required|in:0,1',
            'transfer_conditions.daily_limit' => 'nullable|numeric',
            'transfer_conditions.positions' => 'nullable|array',
            'transfer_conditions.positions.*' => 'string|exists:hr_positions,name_en',
        ];
    }
}
