<?php

namespace App\Modules\Gamification\Unit\Validators;

use App\Core\General\Contracts\EntityValidator;

class UnitAssignmentConditionValidator extends EntityValidator
{
    public function rules(): array
    {
        return  [
            'event' => 'required|exists:core_events,id',
            'user_id_column' => 'nullable|string|max:128',
            'count' => 'nullable|numeric',
            'condition' => 'nullable|array',
        ];
    }
}
