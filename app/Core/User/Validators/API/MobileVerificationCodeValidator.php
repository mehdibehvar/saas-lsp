<?php

namespace App\Core\User\Validators\API;

use App\Core\General\Contracts\EntityValidator;

class MobileVerificationCodeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'otp' => 'required',
            'input' => 'required'
        ];
    }

    public function attributes(): array
    {
        return ['input' => 'شماره موبایل'];
    }
}
