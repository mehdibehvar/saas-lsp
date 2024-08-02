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

namespace App\Core\BPMS\Http\Requests;

use App\Http\Requests\BaseRequest;

class ValidateCallConflictRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'owner'     => 'required|numeric|exists:users,id',
            'user'      => 'nullable|integer|exists:users,id',
            'full_name' => 'required|string|max:128',
            'mobile'    => 'required|mobile',
            'email'     => 'nullable|email|max:255',
        ];
    }
}
