<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;

class RegisterValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:users,email',
            'mobile' => ['required', 'unique:users,mobile', 'regex:/^((\+98|0)?9\d{9})|((\+)?\d{10,12})/'],
            'password' => 'required|confirmed',
        ];
    }
}
