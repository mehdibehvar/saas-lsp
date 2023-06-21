<?php

namespace App\Core\General\Services\Authentication\Validators\OtpBased;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

class LoginValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required',
        ];
    }

    public function attributes(): array
    {
        $userLoginFields = json_decode(setting('user_login_fields', "[]"), true);
        $trans = LoginValidator::transFields($userLoginFields);

        return [
            'input' => $trans
        ];
    }

    public function hasCustomError(): bool
    {
        $input = $this->get('input');
        $userLoginFields = json_decode(setting('user_login_fields', "[]"), true);
        $trans = count($userLoginFields) > 2 ? 'مشخصات' : self::transFields($userLoginFields);
        $userFound = false;

        if (in_array('email', $userLoginFields) && is_valid_email($input)) {
            $userFound = User::query()->where('email', '=', $input)->exists();
            if (! $userFound) {
                $this->setError("کاربری با این $trans یافت نشد!");

                return true;
            }
        }

        if (in_array('mobile', $userLoginFields) && is_valid_mobile($input)) {
            $userFound = $userFound || User::query()->where('mobile', '=', $input)->exists();
            if (! $userFound) {
                $this->setError("کاربری با این $trans یافت نشد!");

                return true;
            }
        }

        if (in_array('username', $userLoginFields) || in_array('national_code', $userLoginFields)) {
            $userFound = $userFound || User::query()->where('username', '=', $input)
                    ->orWhere('national_code', '=', $input)->exists();
            if (! $userFound) {
                $this->setError("کاربری با این $trans یافت نشد!");

                return true;
            }
        }

        if (! $userFound) {
            $this->setError("$trans وارد شده نامعتبر است.");

            return true;
        }

        return false;
    }

    public static function transFields($userLoginFields)
    {
        $availableUserLoginFields = config('platform.available_user_login_fields');
        $text = '';
        foreach ($userLoginFields as $field) {
            $trans = $availableUserLoginFields[$field] ?? $field;
            if (empty($text)) {
                $text .= $trans;
                continue;
            }
            $text .= " یا $trans";
        }

        return $text;
    }
}
