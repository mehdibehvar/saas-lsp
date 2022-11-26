<?php

namespace App\Services\Authentication\Validators\PasswordBased;

use Core\Contracts\RequestValidator;

class VerifyOtpValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validator = $this->validator::make($this->requestData, [
            'email' => 'required|email',
            'otp' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            $this->errors += $validator->errors()->all();
            return true;
        }

        return false;
    }
}
