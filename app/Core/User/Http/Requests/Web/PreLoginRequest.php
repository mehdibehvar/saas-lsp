<?php

namespace App\Core\User\Http\Requests\Web;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Validators\Authentication\HasInput;

class PreLoginRequest extends EntityValidator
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
