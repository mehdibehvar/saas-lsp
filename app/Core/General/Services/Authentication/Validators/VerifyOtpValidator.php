<?php

namespace App\Core\General\Services\Authentication\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

class VerifyOtpValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required',
            'otp' => 'required|numeric',
        ];
    }

    public function attributes(): array
    {
        return [
            'input' => 'کد احراز هویت',
        ];
    }

    public function hasCustomError(): bool
    {
        $input = $this->get('input');
        if (! User::findByMobile($input) && ! User::findByEmail($input)) {
            $this->setError('کاربری با این مشخصات یافت نشد!');

            return true;
        }

        return false;
    }
}
