<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;

class UpdateEmailDirectlyValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:users,email',
            'check' => 'required',
            'user_id' => 'required|exists:users,id',
        ];
    }
}
