<?php

namespace App\Core\Authentication\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Facades\UserService;

class EmailUpdateValidator extends EntityValidator
{
    public function rules(): array
    {
        $user = UserService::user();

        return [
            'input' => 'required|email|unique:users,email,'.$user->id
        ];
    }

    public function attributes(): array
    {
        return ['input' => 'ایمیل'];
    }
}
