<?php

namespace App\Core\User\Http\Requests\Web;

use App\Core\User\Enums\AuthProviders;
use App\Core\User\Validators\Authentication\HasInput;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class LoginRequest extends BaseRequest
{
    use HasInput;

    public function rules(): array
    {
        $recaptchaStatus = setting('google_recaptcha_v3_status');

        return [
            'input' => 'required|string',
            'auth_method' => 'required|in:' . implode(',', array_column(AuthProviders::cases(), 'value')),
            'password' => [Rule::requiredIf(fn () => $this->get('auth_method') == AuthProviders::PasswordProvider->value), 'string'],
            'otp' => [Rule::requiredIf(fn () => $this->get('auth_method') == AuthProviders::OtpProvider->value), 'numeric'],
            'g-recaptcha-response' => [
                ($recaptchaStatus ? 'required' : 'sometimes'),
                ($recaptchaStatus ? 'captcha' : null),
            ],
        ];
    }
}
