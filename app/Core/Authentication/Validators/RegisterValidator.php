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
        $recaptchaStatus = setting('google_recaptcha_v3_status');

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
                'nullable', 'numeric', 'mobile', 'unique:users,mobile'
            ],
            'password' => [
                Rule::requiredIf(fn() => in_array('password', $requiredRegistrationFields)),
                'nullable', "regex:/$passwordRegex/", 'confirmed'
            ],
            'gender' => [
                Rule::requiredIf(fn() => in_array('gender', $requiredRegistrationFields)),
                'nullable', 'in:male,female'
            ],
            'g-recaptcha-response' => [
                ($recaptchaStatus ? 'required' : 'sometimes'),
                ($recaptchaStatus ? 'captcha' : null),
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
