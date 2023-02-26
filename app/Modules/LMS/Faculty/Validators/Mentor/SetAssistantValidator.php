<?php

namespace App\Modules\LMS\Faculty\Validators\Mentor;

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
