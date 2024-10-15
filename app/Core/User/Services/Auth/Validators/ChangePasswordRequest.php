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
use App\Http\Requests\BaseRequest;

class ChangePasswordRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'password' => [
                'required',
            ],
            'new_password' => [
                'required',
                new PasswordDifficultyRule(),
                // The field under validation must have a matching field of {field}_confirmation.
                // For example, if the field under validation is password,
                // a matching password_confirmation field must be present in the input.
                'confirmed',
            ],
            'auth_type' => 'nullable|in:' . implode(',', array_column(AuthType::cases(), 'value')),
        ];
    }

    public function attributes(): array
    {
        return [
            'new_password' => 'پسورد جدید',
        ];
    }
}
