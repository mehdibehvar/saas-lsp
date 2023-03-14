<?php

namespace App\Core\General\Services\Authentication\Validators\OtpBased;

use App\Core\General\Contracts\EntityValidator;

class VerifyOtpValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'mobile' => 'nullable|mobile',
            'email' => 'required_without:mobile|email',
            'otp_1' => 'required|numeric',
            'otp_2' => 'required|numeric',
            'otp_3' => 'required|numeric',
            'otp_4' => 'required|numeric',
            'otp_5' => 'required|numeric',
            'otp_6' => 'required|numeric',
        ];

    }
}
