<?php

namespace App\Core\General\Services\Authentication\Validators\OtpBased;

use App\Core\General\Contracts\EntityValidator;

class VerifyOtpValidator extends EntityValidator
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
