<?php

namespace Core\Persona\Validators;

use Core\Contracts\EntityValidator;

class PersonaQuizValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'answers' => 'required|array',
            'answers.*' => 'numeric|string',
        ];
    }
}
