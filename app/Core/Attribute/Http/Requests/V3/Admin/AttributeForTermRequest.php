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

namespace App\Core\Attribute\Http\Requests\V3\Admin;

use App\Core\Attribute\Enums\AttributeTemplate;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rules\Enum;

class AttributeForTermRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'is_effective_in_price'               => 'required|bool',
            'is_active'               => 'nullable|bool',
            'template'         => ['required', new Enum(AttributeTemplate::class)],
        ];
    }
}
