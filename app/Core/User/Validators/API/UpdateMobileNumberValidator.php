<?php

declare(strict_types=1);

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

namespace App\Core\User\Validators\API;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class UpdateMobileNumberValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => [
                'required',
                'mobile',
                Rule::unique('users', 'mobile')->ignore(auth()->id()),
            ],
        ];
    }

    public function attributes(): array
    {
        return ['input' => 'شماره موبایل'];
    }
}
