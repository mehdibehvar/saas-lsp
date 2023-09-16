<?php

namespace App\Core\Authentication\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Support\Facades\App;

class SendVerificationCodeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required|string',
//            'g-recaptcha-response' => [
//                (setting('google_recaptcha_v3_status') && App::isProduction() ? 'required' : 'sometimes'),
//                'captcha',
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
