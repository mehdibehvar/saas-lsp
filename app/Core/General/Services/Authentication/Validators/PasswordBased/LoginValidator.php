<?php

namespace App\Core\General\Services\Authentication\Validators\PasswordBased;

use App\Core\General\Services\Authentication\Validators\OtpBased\LoginValidator as OtpLoginValidator;

class LoginValidator extends OtpLoginValidator
{
    public function rules(): array
    {
        $rules = parent::rules();

        return array_merge($rules, ['password' => 'required|string']);
    }
}
