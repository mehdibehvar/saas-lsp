<?php

namespace App\Core\General\Services\Authentication\Validators\OtpBased;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

class RegisterValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'mobile_email' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!is_valid_email($this->requestData['mobile_email']) and !is_valid_mobile($this->requestData['mobile_email'])) {
            $this->setError('موبایل یا ایمیل وارد شده نامعتبر است');

            return true;
        }

        if (User::findByMobile($this->requestData['mobile_email'])) {
            $this->setError('موبایل رزرو شده است');

            return true;
        }

        if (User::findByEmail($this->requestData['mobile_email'])) {
            $this->setError('ایمیل رزرو شده است');

            return true;
        }

        return false;
    }
}
