<?php

namespace App\Core\User\Validators\API;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

class VerifyCodeForUpdatingMobileNumberValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required',
            'otp' => 'required|numeric',
        ];
    }

    public function hasCustomError(): bool
    {
        $input = $this->get('input');
        if (!is_valid_email($input) && !is_valid_mobile($input)) {
            $this->setError('شماره موبایل یا ایمیل وارد شده معتبر نمی باشد.');

            return true;
        }

        return false;
    }
}
