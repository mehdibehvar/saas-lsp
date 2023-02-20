<?php

namespace App\Modules\Gamification\Unit\Validators;

use App\Core\General\Contracts\EntityValidator;

class UnitAssignmentConditionValidator extends EntityValidator
{
    public function rules(): array
    {
        return  [
            'event' => 'required|exists:events,id',
            'user_id_column' => 'required|string|max:128',
            'count' => 'required|numeric',
            'condition' => 'nullable|array',
        ];
    }
}
