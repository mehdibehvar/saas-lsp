<?php

namespace App\Core\Platform\Validators;

use App\Core\General\Contracts\EntityValidator;

class ApiSettingValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'keys' => 'required|array',
            'keys.*' => 'string'
        ];
    }
}
