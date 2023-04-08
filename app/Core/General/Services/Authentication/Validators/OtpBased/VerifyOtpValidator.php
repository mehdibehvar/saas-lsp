<?php

namespace App\Core\General\Services\Authentication\Validators\OtpBased;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

class VerifyOtpValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'mobile_email' => 'required',
//            'otp_1' => 'required|numeric',
//            'otp_2' => 'required|numeric',
//            'otp_3' => 'required|numeric',
//            'otp_4' => 'required|numeric',
//            'otp_5' => 'required|numeric',
//            'otp_6' => 'required|numeric',
            'otp' => 'required|numeric'
        ];
    }

    public function hasCustomError(): bool
    {
        if (!User::findByEmail($this->requestData['mobile_email']) and !User::findByMobile($this->requestData['mobile_email'])) {
            $this->setError('کاربر یافت نشد');

            return true;
        }

        return false;
    }
}
