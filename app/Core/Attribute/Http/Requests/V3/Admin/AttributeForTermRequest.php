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

use App\Core\Attribute\Enums\AttributeEntity;
use App\Core\Attribute\Enums\AttributeTemplate;
use App\Core\Attribute\Enums\AttributeType;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class AttributeForTermRequest extends BaseRequest
{
    public function rules(): array
    {
        $validTemplates     = collect(AttributeTemplate::cases())->pluck('value')->toArray();
        return [
            'is_effective_in_price'               => 'required|bool',
            'is_active'               => 'nullable|bool',
            'template'         => ['required', Rule::in($validTemplates)],
        ];
    }
}
