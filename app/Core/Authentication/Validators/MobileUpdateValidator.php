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
            'mobile' => ['required', 'mobile', 'unique:users,mobile,' . $user->id]
        ];
    }

    public function attributes(): array
    {
        return ['input' => 'شماره موبایل'];
    }
}
