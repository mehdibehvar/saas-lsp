<?php

namespace App\Core\General\Services\Authentication\Validators\PasswordBased;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

class RegisterValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required',
            'password' => 'required|confirmed',
        ];
    }

    public function hasCustomError(): bool
    {
        if (User::findByMobile($this->requestData['input'])) {
            $this->setError('موبایل رزور شده است');

            return true;
        }

        if (User::findByEmail($this->requestData['input'])) {
            $this->setError('ایمیل رزور شده است');

            return true;
        }

        return false;
    }
}
