<?php

namespace App\Core\General\Services\Authentication\Validators\OtpBased;

use App\Core\General\Contracts\EntityValidator;

class LoginValidator extends EntityValidator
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
}
