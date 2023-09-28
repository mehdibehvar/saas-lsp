<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;

class UpdatePasswordDirectlyValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'password' => 'required|min:8',
            'check' => 'required',
            'user_id' => 'required|exists:users,id',
        ];
    }
}
