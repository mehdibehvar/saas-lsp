<?php

namespace App\Modules\Gamification\Validators;

use App\Modules\Gamification\Enums\UnitType;
use App\Core\General\Contracts\EntityValidator;

class UnitValidator extends EntityValidator
{
    public function rules(): array
    {
        $unit = request()->route('gamificationUnit');
        $is_image_required = ! $unit || ! $unit->exists;

        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => 'required|string|max:256',
            'type' => 'required|in:'.UnitType::COIN->value.','.UnitType::POINT->value,
            'is_buyable' => 'required|in:0,1',
            'is_cashable' => 'required|in:0,1',
            'is_active' => 'nullable|in:on',
            'price' => 'required|numeric',
            'icon_image' => $is_image_required ? 'required' : 'nullable',
            'icon_code' => 'required|string',
            // payload properties
            'payload' => 'required|array',
            'payload.title' => 'required|string|max:512',
            'payload.description' => 'required|string|max:4096',
            // roles
            'access_for' => 'required|array',
            'access_for.roles.*' => 'string|exists:user_roles,name_en',
            // convert conditions
            'convert_conditions' => 'required|array',
            'convert_conditions.can_convert' => 'required|in:0,1',
            'convert_conditions.daily_limit' => 'nullable|numeric',
            'convert_conditions.types' => 'nullable|array',
            // transfer conditions
            'transfer_conditions.can_transfer' => 'required|in:0,1',
            'transfer_conditions.daily_limit' => 'nullable|numeric',
            'transfer_conditions.roles' => 'nullable|array',
            'transfer_conditions.roles.*' => 'string|exists:user_roles,name_en',
        ];
    }
}
