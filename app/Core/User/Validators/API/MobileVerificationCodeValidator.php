<?php

declare(strict_types=1);

namespace App\Core\User\Validators\API;

use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;

class MobileVerificationCodeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required',
            'otp' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        $mobile = StringUtility::transformMobile((string) $this->get('input'));
        if (! is_valid_mobile($mobile)) {
            $this->setError('شماره موبایل یا ایمیل وارد شده معتبر نمی باشد.');

            return true;
        }

        if (User::findByMobile($mobile)) {
            $this->setError('شماره موبایل از قبل رزور شده است.');

            return true;
        }

        return false;
    }
}
