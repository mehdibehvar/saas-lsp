<?php

namespace App\Core\General\Services\Authentication\Validators\PasswordBased;

use App\Core\General\Contracts\EntityValidator;

class VerifyOtpValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'mobile_email' => 'required',
            'otp_1' => 'nullable|numeric',
            'otp_2' => 'nullable|numeric',
            'otp_3' => 'nullable|numeric',
            'otp_4' => 'nullable|numeric',
            'otp_5' => 'nullable|numeric',
            'otp_6' => 'nullable|numeric',
            'otp' => 'nullable|numeric'
        ];
    }

    public function hasCustomError(): bool
    {
        if ((!isset($this->requestData['otp_1']) or is_null($this->requestData['otp_1'])) and (!isset($this->requestData['otp']) or is_null($this->requestData['otp']))) {
            $this->setError('کد احراز هویت اجباری است');

            return true;
        }

        return false;
    }
}
