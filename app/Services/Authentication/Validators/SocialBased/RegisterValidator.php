<?php

namespace App\Services\Authentication\Validators\SocialBased;

use Core\Contracts\RequestValidator;

class RegisterValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validator = $this->validator::make($this->requestData, [
            'name' => 'nullable|string',
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            $this->errors += $validator->errors()->all();
            return true;
        }

        return false;
    }
}
