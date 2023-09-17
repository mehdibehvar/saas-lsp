<?php

namespace App\Core\Authentication\Validators;

use App\Core\General\Contracts\EntityValidator;

class SendVerificationCodeValidator extends EntityValidator
{
    public function rules(): array
    {
//        $recaptchaStatus = setting('google_recaptcha_v3_status');

        return [
            'input' => 'required|string',
//            'g-recaptcha-response' => [
//                ($recaptchaStatus ? 'required' : 'sometimes'),
//                ($recaptchaStatus ? 'captcha' : null),
//            ],
        ];
    }

    public function hasCustomError(): bool
    {
        $input = $this->get('input');
        if (!is_valid_email($input) && !is_valid_mobile($input)) {
            $this->setError('شماره موبایل یا ایمیل وارد شده معتبر نمی باشد!');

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
