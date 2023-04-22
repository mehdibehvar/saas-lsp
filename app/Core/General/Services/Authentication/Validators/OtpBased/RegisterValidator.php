<?php

namespace App\Core\General\Services\Authentication\Validators\OtpBased;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

class RegisterValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!is_valid_email($this->requestData['input']) and !is_valid_mobile($this->requestData['input'])) {
            $this->setError('موبایل یا ایمیل وارد شده نامعتبر است');

            return true;
        }

        if (User::findByMobile($this->requestData['input'])) {
            $this->setError('موبایل رزرو شده است');

            return true;
        }

        if (User::findByEmail($this->requestData['input'])) {
            $this->setError('ایمیل رزرو شده است');

            return true;
        }

        return false;
    }
}
