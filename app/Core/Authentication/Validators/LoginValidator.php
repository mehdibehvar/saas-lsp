<?php

namespace App\Core\Authentication\Validators;

use App\Core\Authentication\Enums\AuthProviders;
use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;
use Illuminate\Validation\Rule;

class LoginValidator extends EntityValidator
{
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

    public function hasCustomError(): bool
    {
        $input = $this->get('input');
        $userLoginFields = get_user_login_fields();

        if (in_array('email', $userLoginFields) && is_valid_email($input)) {
            if (User::query()->where('email', '=', $input)->exists()) {
                return false;
            }
        }

        if (in_array('mobile', $userLoginFields) && is_valid_mobile($input)) {
            if (User::query()->where('mobile', '=', $input)->exists()) {
                return false;
            }
        }

        if (in_array('username', $userLoginFields) || in_array('national_code', $userLoginFields)) {
            if (User::query()->where('username', '=', $input)
                ->orWhere('national_code', '=', $input)->exists()) {
                return false;
            }
        }

        $this->setError('مشخصات وارد شده با اطلاعات ما سازگار نیست.');

        return true;
    }

    public function attributes(): array
    {
        return [
            'input' => auth_label(),
        ];
    }
}
