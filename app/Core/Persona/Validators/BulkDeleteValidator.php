<?php

namespace Core\Persona\Validators;

use Core\Contracts\EntityValidator;

class BulkDeleteValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'ids' => 'required|array',
            'ids.*' => 'numeric',
        ];
    }
}
