<?php

namespace Core\Persona\Validators;

use Core\Contracts\RequestValidator;
use Illuminate\Support\Facades\Validator;

class PersonaValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestData, [
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:512',
            'description' => 'nullable|string|max:2048',
            // [AnswersShape(['int' => "array|string", '21' => [1,2], '34' => "descriptive text"])]
            'answers' => 'required|array',
            'is_active' => 'nullable|in:0,1',
        ]);

        if ($validation->fails()) {
            $this->errors += $validation->errors()->all();

            return $validation->fails();
        }

        return false;
    }
}
