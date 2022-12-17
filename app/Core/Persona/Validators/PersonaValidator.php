<?php

namespace Core\Persona\Validators;

use Core\Contracts\EntityValidator;

class PersonaValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:512',
            'description' => 'nullable|string|max:2048',
            // [AnswersShape(['int' => "array|string", '21' => [1,2], '34' => "descriptive text"])]
            'answers' => 'nullable|array',
            'is_active' => 'nullable|in:on',
        ];
    }
}
