<?php

namespace Core\Persona\Validators;

use Core\Contracts\RequestValidator;
use Illuminate\Support\Facades\Validator;

class BulkDeletePersonaValidator extends RequestValidator
{

    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestData, [
            'ids' => 'required|array',
            'ids.*' => 'numeric'
        ]);

        if ($validation->fails()) {
            $this->errors += $validation->errors()->all();

            return $validation->fails();
        }

        return false;
    }
}
