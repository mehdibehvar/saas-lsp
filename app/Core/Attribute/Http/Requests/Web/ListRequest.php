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

namespace App\Core\Attribute\Http\Requests\Web;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class ListRequest extends BaseRequest
{
    private array $withWhileList = [
        'categories',
        'values',
    ];

    public function rules()
    {
        return [
            'with' => ['nullable', 'string', Rule::in($this->withWhileList)],
        ];
    }
}
