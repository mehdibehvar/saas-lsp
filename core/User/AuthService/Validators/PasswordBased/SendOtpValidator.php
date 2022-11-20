<?php

namespace Core\User\AuthService\Validators\PasswordBased;

use Services\Contracts\RequestValidator;

class SendOtpValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validator = $this->validator::make($this->requestData, [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            $this->errors += $validator->errors()->all();
            return true;
        }

        return false;
    }
}
