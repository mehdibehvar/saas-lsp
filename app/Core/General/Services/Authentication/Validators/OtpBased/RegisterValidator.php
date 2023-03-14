<?php

namespace App\Core\General\Services\Authentication\Validators\OtpBased;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

class RegisterValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'mobile' => 'nullable|mobile',
            'email' => 'required_without:mobile|email',
        ];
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
