<?php

namespace App\Core\Authentication\Validators;

use App\Core\Authentication\Enums\AuthProviders;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class RegisterValidator extends EntityValidator
{
    use HasPasswordDifficulty;

    public function rules(): array
    {
        $passwordRegex = $this->getRegex();
        $requiredRegistrationFields = get_required_registration_fields();

        return [
            'auth_method' => 'required|in:' . implode(',', array_column(AuthProviders::cases(), 'value')),
            'name' => ['nullable', 'string', 'min:3'],
            'display_name' => [
                Rule::requiredIf(fn() => in_array('display_name', $requiredRegistrationFields)),
                'nullable', 'string', 'min:3'
            ],
            'national_code' => [
                Rule::requiredIf(fn() => in_array('national_code', $requiredRegistrationFields)),
                'nullable', 'string', 'min:3', 'unique:users,national_code'
            ],
            'username' => [
                Rule::requiredIf(fn() => in_array('username', $requiredRegistrationFields)),
                'nullable', 'string', 'min:3', 'unique:users,username'
            ],
            'email' => [
                Rule::requiredIf(fn() => in_array('email', $requiredRegistrationFields)),
                'nullable', 'email', 'unique:users,email'
            ],
            'mobile' => [
                Rule::requiredIf(fn() => in_array('mobile', $requiredRegistrationFields)),
                'nullable', 'numeric', 'regex:/^(\+98|0)?9\d{9}$/', 'unique:users,mobile'
            ],
            'password' => [
                Rule::requiredIf(fn() => in_array('password', $requiredRegistrationFields)),
                'nullable', "regex:/$passwordRegex/", 'confirmed'
            ],
            'sex' => [
                Rule::requiredIf(fn() => in_array('sex', $requiredRegistrationFields)),
                'nullable', 'in:male,female'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'password.regex' => $this->passwordFailMessage()
        ];
    }
}
