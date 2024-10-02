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
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class LoginOrRegisterRequest extends BaseRequest
{
    public function rules(): array
    {
        $method = $this->get('auth_method');

        return [
            'input'       => 'required|string',
            'auth_method' => 'required|in:' . implode(',', array_column(AuthProviders::cases(), 'value')),
            'password'    => [
                Rule::requiredIf(static fn () => $method === AuthProviders::PasswordProvider->value),
                'string',
            ],
            'otp' => [
                Rule::requiredIf(static fn () => $method === AuthProviders::OtpProvider->value),
                'numeric',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'input' => auth_label(),
        ];
    }
}
