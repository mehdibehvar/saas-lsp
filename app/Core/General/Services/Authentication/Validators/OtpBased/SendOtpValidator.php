<?php

namespace App\Core\General\Services\Authentication\Validators\OtpBased;

use App\Core\General\Contracts\EntityValidator;

class SendOtpValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required',
        ];
    }

    public function attributes(): array
    {
        return [
            'input' => ' شماره موبایل یا ایمیل'
        ];
    }

    public function hasCustomError(): bool
    {
        if (!is_valid_email($this->requestData['input']) and !is_valid_mobile($this->requestData['input'])) {
            $this->setError(' شماره موبایل یا ایمیل وارد شده نامعتبر است');

            return true;
        }

        return false;
    }
}
