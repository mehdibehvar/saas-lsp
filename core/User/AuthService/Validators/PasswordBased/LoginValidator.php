<?php

namespace Core\User\AuthService\Validators\PasswordBased;

use Services\Contracts\RequestValidator;

class LoginValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validator = $this->validator::make($this->requestData, [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            $this->errors += $validator->errors()->all();
            return true;
        }

        return false;
    }
}
