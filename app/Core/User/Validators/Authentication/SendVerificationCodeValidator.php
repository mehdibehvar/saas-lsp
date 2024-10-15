<?php

namespace App\Core\User\Validators\Authentication;

use App\Core\General\Contracts\EntityValidator;

class SendVerificationCodeValidator extends EntityValidator
{
    use HasInput;

    public function rules(): array
    {
        $recaptchaStatus = setting('google_recaptcha_v3_status');

        return [
            'input' => 'required|string',
            'g-recaptcha-response' => [
                ($recaptchaStatus ? 'required' : 'sometimes'),
                ($recaptchaStatus ? 'captcha' : null),
            ],
        ];
    }
}
