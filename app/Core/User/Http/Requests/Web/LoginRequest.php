<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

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
            'input'       => 'required|string',
            'auth_method' => 'required|in:' . implode(',', array_column(AuthProviders::cases(), 'value')),
            'password'    => [
                Rule::requiredIf(fn () => $this->get('auth_method') === AuthProviders::PasswordProvider->value),
                'string',
            ],
            'otp' => [
                Rule::requiredIf(fn () => $this->get('auth_method') === AuthProviders::OtpProvider->value),
            ],
            'g-recaptcha-response' => [
                $recaptchaStatus ? 'required' : 'sometimes',
                $recaptchaStatus ? 'captcha' : null,
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'auth_method' => 'متد لاگین',
        ];
    }
}
