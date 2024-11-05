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

namespace App\Core\User\Services\Auth\Validators;

use App\Core\User\Services\Auth\Types\AuthType;
use App\Core\User\Validators\Authentication\HasPasswordDifficulty;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends BaseRequest
{
    use HasPasswordDifficulty;

    public function rules(): array
    {
        $passwordRegex   = $this->getRegex();
        $requiredFields  = get_required_registration_fields();
        $recaptchaStatus = setting('google_recaptcha_v3_status');

        return [
            'auth_type'    => 'nullable|in:' . implode(',', array_column(AuthType::cases(), 'value')),
            'name'         => ['nullable', 'string', 'min:3'],
            'display_name' => [
                Rule::requiredIf(static fn () => \in_array('display_name', $requiredFields, true)),
                'nullable',
                'string',
                'min:3',
            ],
            'national_code' => [
                Rule::requiredIf(static fn () => \in_array('national_code', $requiredFields, true)),
                'nullable',
                'string',
                'min:3',
                'unique:users,national_code',
            ],
            'username' => [
                Rule::requiredIf(static fn () => \in_array('username', $requiredFields, true)),
                'nullable',
                'string',
                'min:3',
                'unique:users,username',
            ],
            'email' => [
                Rule::requiredIf(static fn () => \in_array('email', $requiredFields, true)),
                'nullable',
                'email',
                'unique:users,email',
            ],
            'mobile' => [
                Rule::requiredIf(static fn () => \in_array('mobile', $requiredFields, true)),
                'nullable',
                'mobile',
                'unique:users,mobile',
            ],
            'password' => [
                Rule::requiredIf(static fn () => \in_array('password', $requiredFields, true)),
                'nullable',
                "regex:/{$passwordRegex}/",
                'confirmed',
            ],
            'gender' => [
                Rule::requiredIf(static fn () => \in_array('gender', $requiredFields, true)),
                'nullable',
                'in:male,female',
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

    public function messages(): array
    {
        return [
            'password.regex' => $this->passwordFailMessage(),
        ];
    }
}
