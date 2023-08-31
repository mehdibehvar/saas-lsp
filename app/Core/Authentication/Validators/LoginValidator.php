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
        $userLoginFields = get_user_login_fields();
        $trans = count($userLoginFields) > 2 ? 'مشخصات' : auth_label();
        $userFound = false;

        if (in_array('email', $userLoginFields) && is_valid_email($input)) {
            $userFound = User::query()->where('email', '=', $input)->exists();
            if (!$userFound) {
                $this->setError("کاربری با این $trans یافت نشد!");

                return true;
            }
        }

        if (in_array('mobile', $userLoginFields) && is_valid_mobile($input)) {
            $userFound = $userFound || User::query()->where('mobile', '=', $input)->exists();
            if (!$userFound) {
                $this->setError("کاربری با این $trans یافت نشد!");

                return true;
            }
        }

        if (in_array('username', $userLoginFields) || in_array('national_code', $userLoginFields)) {
            $userFound = $userFound || User::query()->where('username', '=', $input)
                    ->orWhere('national_code', '=', $input)->exists();
            if (!$userFound) {
                $this->setError("کاربری با این $trans یافت نشد!");

                return true;
            }
        }

        if (!$userFound) {
            $this->setError("$trans وارد شده نامعتبر است.");

            return true;
        }

        return false;
    }
}
