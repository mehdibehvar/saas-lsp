<?php

namespace App\Core\Mentor\Validators;

use App\Core\General\Contracts\EntityValidator;

class SetAssistantValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'is_assistant' => 'required|in:1,0',
        ];
    }
}
