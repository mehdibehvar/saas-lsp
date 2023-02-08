<?php

namespace Modules\Gamification\Validators;

use App\Modules\Gamification\Enums\UnitType;
use Core\Contracts\EntityValidator;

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
            'price' => 'required|numeric',
            'icon_image' => $is_image_required ? 'required' : 'nullable',
            'icon_code' => 'required|string'
        ];
    }
}
