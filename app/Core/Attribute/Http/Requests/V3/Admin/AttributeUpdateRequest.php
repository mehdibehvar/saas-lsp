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

class AttributeUpdateRequest extends BaseRequest
{
    public function rules()
    {
        $validFilterType     = collect(AttributeType::cases())->pluck('value')->toArray();
        $validFilterEntity   = collect(AttributeEntity::cases())->pluck('value')->toArray();
        $validFilterTemplate = collect(AttributeTemplate::cases())->pluck('value')->toArray();

        return [
            'name_fa'               => 'required|string|max:100',
            'name_en'               => 'required|string|max:100',
            'is_filterable'         => 'nullable|boolean',
            'is_active'             => 'nullable|boolean',
            'is_important'          => 'nullable|boolean',
            'is_effective_at_price' => 'nullable|boolean',
            'sort_order'            => 'required|integer',
            'icon'                  => 'nullable|string',
            'categories'            => 'required|array',
            'categories.*'          => 'exists:core_terms,id',
            'attribute_type'        => ['required', Rule::in($validFilterType)],
            'attribute_entity'      => ['required', Rule::in($validFilterEntity)],
            'attribute_template'    => ['required', Rule::in($validFilterTemplate)],
        ];
    }
}
