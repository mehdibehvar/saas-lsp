<?php

namespace App\Core\Quiz\Validators;

use App\Core\General\Contracts\EntityValidator;

class UserParticipateQuizValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'answers' => 'required|array',
        ];
    }
}
