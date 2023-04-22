<?php

namespace App\Core\General\Services\Authentication\Validators\PasswordBased;

use App\Core\General\Contracts\EntityValidator;

class LoginValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required',
            'password' => 'required|string',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!is_valid_email($this->requestData['input']) and !is_valid_mobile($this->requestData['input'])) {
            $this->setError('موبایل یا ایمیل وارد شده نامعتبر است');

            return true;
        }


        return false;
    }
}
