<?php

namespace App\Core\Authentication\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Support\Facades\App;

class ResetPasswordValidator extends EntityValidator
{
    use HasPasswordDifficulty;

    public function rules(): array
    {
        $passwordRegex = $this->getRegex();

        return [
            'password' => 'required', "regex:/$passwordRegex/", 'confirmed',
            'g-recaptcha-response' => [
                (setting('google_recaptcha_v3_status') && App::isProduction() ? 'required' : 'sometimes'),
                'captcha',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'password.regex' => $this->passwordFailMessage()
        ];
    }
}
