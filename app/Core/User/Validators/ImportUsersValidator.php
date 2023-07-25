<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;

class ImportUsersValidator extends EntityValidator
{

    public function rules(): array
    {
        return [
//            'file' => 'required|mimes:csv',
        ];
    }

    public function hasCustomError(): bool
    {
        return false;
    }
}
