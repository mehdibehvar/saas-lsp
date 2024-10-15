<?php

namespace App\Core\User\Validators\Authentication;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

class VerifyVerificationCodeValidator extends EntityValidator
{
    public function rules(): array
    {
        $recaptchaStatus = setting('google_recaptcha_v3_status');

        return [
            'input' => 'required',
            'otp' => 'required|numeric',
            'g-recaptcha-response' => [
                ($recaptchaStatus ? 'required' : 'sometimes'),
                ($recaptchaStatus ? 'captcha' : null),
            ],
        ];
    }

    public function hasCustomError(): bool
    {
        $input = $this->get('input');
        if (!is_valid_email($input) && !is_valid_mobile($input)) {
            $this->setError('شماره موبایل یا ایمیل وارد شده معتبر نمی باشد.');

            return true;
        }

        if (!User::findByMobile($input) && !User::findByEmail($input)) {
            $this->setError('شما در سایت عضو نیستید ابتدا در سایت عضو شوید.');

            return true;
        }

        return false;
    }

    public function attributes(): array
    {
        return [
            'input' => auth_label(),
        ];
    }
}
