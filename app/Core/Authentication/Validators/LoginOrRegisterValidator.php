<?php

namespace App\Core\Authentication\Validators;

use App\Core\Authentication\Enums\AuthProviders;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class LoginOrRegisterValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required|string',
            'auth_method' => 'required|in:'.implode(',', array_column(AuthProviders::cases(), 'value')),
            'password' => [Rule::requiredIf(fn() => $this->get('auth_method') == AuthProviders::PasswordProvider->value), 'string'],
            'otp' => [Rule::requiredIf(fn() => $this->get('auth_method') == AuthProviders::OtpProvider->value), 'numeric'],
        ];
    }

    public function hasCustomError(): bool
    {
        $input = $this->get('input');
        $authMethod = $this->get('auth_method');
        if ($authMethod == AuthProviders::OtpProvider->value && !is_valid_email($input) && !is_valid_mobile($input)) {
            $this->setError('شماره موبایل یا ایمیل وارد شده معتبر نمی باشد.');

            return true;
        }

        return false;
    }

    public function attributes(): array
    {
        return [
            'input' => auth_label(),
        ];
    }
}
