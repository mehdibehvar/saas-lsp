<?php

namespace App\Services\Authentication\Validators\PasswordBased;

use Core\Contracts\RequestValidator;

class RegisterValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validator = $this->validator::make($this->requestData, [
            'display_name' => 'required|string|min:2|max:255',
            'email' => 'required|email',
            'password' => 'required|confirmed',
        ]);

        if ($validator->fails()) {
            $this->errors += $validator->errors()->all();
            return true;
        }

        return false;
    }
}
