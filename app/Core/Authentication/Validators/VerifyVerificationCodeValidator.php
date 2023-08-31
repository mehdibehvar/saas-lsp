<?php

namespace App\Core\Authentication\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

class VerifyVerificationCodeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required',
            'otp' => 'required|numeric',
        ];
    }

    public function hasCustomError(): bool
    {
        $input = $this->get('input');
        if (!User::findByMobile($input) && !User::findByEmail($input)) {
            $this->setError('کاربری با این مشخصات یافت نشد!');

            return true;
        }

        return false;
    }
}
