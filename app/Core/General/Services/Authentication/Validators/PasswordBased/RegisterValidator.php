<?php

namespace App\Core\General\Services\Authentication\Validators\PasswordBased;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

class RegisterValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'mobile_email' => 'required',
            'password' => 'required|confirmed',
        ];
    }

    public function hasCustomError(): bool
    {
        if (User::findByMobile($this->requestData['mobile_email'])) {
            $this->setError('موبایل رزور شده است');

            return true;
        }

        if (User::findByEmail($this->requestData['mobile_email'])) {
            $this->setError('ایمیل رزور شده است');

            return true;
        }

        return false;
    }
}
