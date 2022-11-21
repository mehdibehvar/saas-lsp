<?php

namespace Core\User\AuthService\Validators\OtpBased;

use Core\Contracts\RequestValidator;

class RegisterValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validator = $this->validator::make($this->requestData, [
            'mobile' => 'nullable|mobile|unique:users,mobile',
            'email' => 'required_without:mobile|email|unique:users,email',
        ]);

        if ($validator->fails()) {
            $this->errors += $validator->errors()->all();
            return true;
        }

        return false;
    }
}
