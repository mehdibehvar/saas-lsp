<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;

class CreateUserValidator extends EntityValidator
{

    public function rules(): array
    {
        return [
            'real_name' => 'required',
            'mobile' => 'required|mobile|unique:users,mobile',
            'email' => 'required|email|unique:users,email',
            'got_acceptance_to_create_user' => 'nullable|in:on',
            'mobile_verified' => 'nullable|in:on',
            'send_login_info' => 'nullable|in:on',
            'password' => 'nullable|min:8'
        ];
    }
}
