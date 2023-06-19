<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;

class RegisterValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'display_name' => 'required|string|min:3',
            'email' => 'required|email|unique:users,email',
            'mobile' => ['required', 'unique:users,mobile', 'regex:/^((\+98|0)?9\d{9})|((\+)?\d{10,12})/'],
            'password' => 'required|confirmed',
        ];
    }

    public function attributes(): array
    {
        return [
            'display_name' => 'نام و نام خانوادگی',
            'email' => 'ایمیل',
            'mobile' => 'شماره موبایل',
            'password' => 'رمز عبور',
        ];
    }
}
