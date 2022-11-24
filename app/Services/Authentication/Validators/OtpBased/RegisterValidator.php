<?php

namespace App\Services\Authentication\Validators\OtpBased;

use Core\Contracts\RequestValidator;
use Modules\User\Entities\User;

class RegisterValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validator = $this->validator::make($this->requestData, [
            'mobile' => 'nullable|mobile',
            'email' => 'required_without:mobile|email',
        ]);

        if ($validator->fails()) {
            $this->errors += $validator->errors()->all();
            return true;
        }

        return false;
    }

    public function checkMobileIsUnique(): bool
    {
        return User::findByMobile($this->requestData['mobile'] ?? '') == null;
    }

    public function checkEmailIsUnique(): bool
    {
        return User::findByEmail($this->requestData['email'] ?? '') == null;
    }
}
