<?php

namespace App\Core\Authentication\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Facades\UserService;

class MobileUpdateValidator extends EntityValidator
{
    public function rules(): array
    {
        $user = UserService::user();

        return [
            'input' => [
                'required',
                'regex:/^((\+98|0)?9\d{9})|((\+)?\d{10,12})/',
                'unique:users,mobile,' . $user->id,
            ]
        ];
    }

    public function attributes(): array
    {
        return ['input' => 'شماره موبایل'];
    }
}
