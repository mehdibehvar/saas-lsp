<?php

namespace App\Core\General\Services\Authentication\Validators\OtpBased;

use App\Core\General\Contracts\EntityValidator;

class LoginValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'mobile' => 'nullable|mobile',
            'email' => 'required_without:mobile|email',
        ];
    }
}
