<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;

class UpdatePositionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'position' => 'required|exists:hr_positions,id',
            'other_positions' => 'nullable|array',
            'other_positions.*' => 'exists:hr_positions,id',
        ];
    }
}
