<?php

namespace App\Core\Persona\Validators;

use App\Core\General\Contracts\EntityValidator;

class PersonaValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'public_name' => 'nullable|string|max:255',
            'description' => 'required|string|max:2048',
            // [AnswersShape(['int' => "array|string", '21' => [1,2], '34' => "descriptive text"])]
            'answers' => 'nullable|array',
            'is_active' => 'nullable|in:on',
            'unique_id' => 'string|size:32'
        ];
    }
}
