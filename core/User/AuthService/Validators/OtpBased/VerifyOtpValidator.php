<?php

namespace Core\User\AuthService\Validators\OtpBased;

use Services\Contracts\RequestValidator;

class VerifyOtpValidator extends RequestValidator
{

    public function hasErrors(): bool
    {
       $validator = $this->validator::make($this->requestData, [
           'mobile' => 'nullable|mobile',
           'email' => 'required_without:mobile|email',
           'otp' => 'required|numeric',
       ]);

        if ($validator->fails()) {
            $this->errors += $validator->errors()->all();
            return true;
        }

        return false;
    }
}
