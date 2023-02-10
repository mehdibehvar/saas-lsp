<?php

namespace App\Core\Persona\Validators;

use App\Core\Contracts\EntityValidator;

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
