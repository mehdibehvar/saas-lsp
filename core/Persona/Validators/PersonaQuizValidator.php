<?php

namespace Core\Persona\Validators;

use Core\Contracts\RequestValidator;
use Illuminate\Support\Facades\Validator;

class PersonaQuizValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestData, [
            'answers' => 'required|array',
            'answers.*' => 'numeric|string'
        ]);

        if ($validation->fails()) {
            $this->errors += $validation->errors()->all();

            return $validation->fails();
        }

        return false;
    }
}
