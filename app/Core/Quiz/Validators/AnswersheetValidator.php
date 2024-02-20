<?php

namespace App\Core\Quiz\Validators;

use App\Core\General\Contracts\EntityValidator;

class AnswersheetValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'note' => 'nullable|string',
            'point' => 'nullable|numeric|min:0'
        ];
    }
}
