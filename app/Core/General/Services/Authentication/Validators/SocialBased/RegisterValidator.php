<?php

namespace App\Core\General\Services\Authentication\Validators\SocialBased;

use App\Core\General\Contracts\EntityValidator;

class RegisterValidator extends EntityValidator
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
