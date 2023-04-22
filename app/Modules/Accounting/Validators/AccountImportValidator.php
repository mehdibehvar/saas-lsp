<?php

namespace App\Modules\Accounting\Validators;

use App\Core\General\Contracts\EntityValidator;

class AccountImportValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'json-file' => 'required|mimes:json',
        ];
    }
}
