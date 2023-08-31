<?php

namespace App\Core\Authentication\Validators;

use App\Core\General\Contracts\EntityValidator;

class ResetPasswordValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'password' => 'required|confirmed|min:6',
        ];
    }
}
