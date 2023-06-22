<?php

namespace App\Core\General\Services\Authentication\Validators\OtpBased;

use App\Core\User\Entities\User;

class SendOtpValidator extends LoginValidator
{
    public function hasCustomError(): bool
    {
        $input = $this->get('input');

        if (is_valid_email($input)) {
            if (! User::query()->where('email', '=', $input)->exists()) {
                $this->setError('کاربری با این ایمیل یافت نشد!');

                return true;
            }
        }

        if (is_valid_mobile($input)) {
            if (! User::query()->where('mobile', '=', $input)->exists()) {
                $this->setError('کاربری با این شماره موبایل یافت نشد!');

                return true;
            }
        }

        return false;
    }
}
