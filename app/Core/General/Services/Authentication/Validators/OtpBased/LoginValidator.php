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

    public function hasCustomError(): bool
    {
        $input = $this->get('input');
        if (!is_valid_email($input) && !is_valid_mobile($input)) {
            $this->setError('موبایل یا ایمیل وارد شده نامعتبر است');

            return true;
        }

        if (is_valid_email($input) && !User::query()->where('email', '=', $input)->exists()) {
            $this->setError('کاربری با این مشخصات یافت نشد!');

            return true;
        }

        if (is_valid_mobile($input) && !User::query()->where('mobile', '=', $input)->exists()) {
            $this->setError('کاربری با این مشخصات یافت نشد!');

            return true;
        }

        return false;
    }
}
