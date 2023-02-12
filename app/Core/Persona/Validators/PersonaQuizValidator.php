<?php

namespace App\Core\Persona\Validators;

use App\Core\General\Contracts\EntityValidator;

class PersonaQuizValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'answers' => 'required|array',
        ];
    }
}
