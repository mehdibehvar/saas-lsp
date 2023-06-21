<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class RegisterValidator extends EntityValidator
{
    public function rules(): array
    {
        $userLoginFields = json_decode(setting('required_registration_fields', "[]"), true) ?? [];

        return [
            'name' => ['nullable', 'string', 'min:3'],
            'display_name' => [Rule::requiredIf(fn() => in_array('display_name', $userLoginFields)), 'nullable', 'string', 'min:3'],
            'national_code' => [Rule::requiredIf(fn() => in_array('national_code', $userLoginFields)), 'nullable', 'string', 'min:3'],
            'username' => [Rule::requiredIf(fn() => in_array('username', $userLoginFields)), 'nullable', 'string', 'min:3'],
            'email' => [Rule::requiredIf(fn() => in_array('email', $userLoginFields)), 'nullable', 'email', 'unique:users,email'],
            'mobile' => [Rule::requiredIf(fn() => in_array('mobile', $userLoginFields)), 'nullable', 'unique:users,mobile', 'regex:/^((\+98|0)?9\d{9})|((\+)?\d{10,12})/'],
            'password' => [Rule::requiredIf(fn() => in_array('password', $userLoginFields)), 'nullable', 'confirmed'],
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
