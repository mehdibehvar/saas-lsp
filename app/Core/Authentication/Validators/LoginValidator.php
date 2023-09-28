<?php

namespace App\Core\Authentication\Validators;

use App\Core\Authentication\Enums\AuthProviders;
use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;
use Illuminate\Validation\Rule;

class LoginValidator extends EntityValidator
{
    use HasInput;

    public function rules(): array
    {
        $recaptchaStatus = setting('google_recaptcha_v3_status');

        return [
            'input' => 'required|string',
            'auth_method' => 'required|in:' . implode(',', array_column(AuthProviders::cases(), 'value')),
            'password' => [Rule::requiredIf(fn() => $this->get('auth_method') == AuthProviders::PasswordProvider->value), 'string'],
            'otp' => [Rule::requiredIf(fn() => $this->get('auth_method') == AuthProviders::OtpProvider->value), 'numeric'],
            'g-recaptcha-response' => [
                ($recaptchaStatus ? 'required' : 'sometimes'),
                ($recaptchaStatus ? 'captcha' : null),
            ],
        ];
    }
}
