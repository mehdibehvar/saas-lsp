<?php

namespace App\Modules\Gamification\Gift\Validators;

use App\Core\General\Contracts\EntityValidator;

class GiftUnlockConditionValidator extends EntityValidator
{
    public function rules(): array
    {
        return  [
            'event' => 'required|exists:core_events,id',
            'user_id_column' => 'required|string|max:128',
            'condition' => 'nullable|array',
            'title' => 'required|max:512',
            'expired_at' => 'nullable',
        ];
    }
}
