<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class RegisterValidator extends EntityValidator
{
    public function rules(): array
    {
        $requiredRegistrationFields = get_required_registration_fields();

        return [
            'name' => ['nullable', 'string', 'min:3'],
            'display_name' => [
                Rule::requiredIf(fn() => in_array('display_name', $requiredRegistrationFields)),
                'nullable', 'string', 'min:3'
            ],
            'national_code' => [
                Rule::requiredIf(fn() => in_array('national_code', $requiredRegistrationFields)),
                'nullable', 'string', 'min:3'
            ],
            'username' => [
                Rule::requiredIf(fn() => in_array('username', $requiredRegistrationFields)),
                'nullable', 'string', 'min:3'
            ],
            'email' => [
                Rule::requiredIf(fn() => in_array('email', $requiredRegistrationFields)),
                'nullable', 'email', 'unique:users,email'
            ],
            'mobile' => [
                Rule::requiredIf(fn() => in_array('mobile', $requiredRegistrationFields)),
                'nullable', 'unique:users,mobile', 'regex:/^(\+98|0)?9\d{9}$/'
            ],
            'password' => [
                Rule::requiredIf(fn() => in_array('password', $requiredRegistrationFields)),
                'nullable', 'confirmed'
            ],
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
