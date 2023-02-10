<?php

namespace App\Core\Persona\Validators;

use App\Core\General\Contracts\EntityValidator;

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
