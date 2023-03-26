<?php

namespace App\Core\General\Services\Authentication\Validators\PasswordBased;

use App\Core\General\Contracts\EntityValidator;

class LoginValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'mobile_email' => 'required',
            'password' => 'required|string',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!is_valid_email($this->requestData['mobile_email']) and !is_valid_mobile($this->requestData['mobile_email'])) {
            $this->setError('موبایل یا ایمیل وارد شده نامعتبر است');

            return true;
        }


        return false;
    }
}
