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

namespace App\Core\Brand\Http\Requests\V3\Admin;

use App\Core\Brand\Enums\ContactInfoType;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class BrandContactInfoStoreRequest extends BaseRequest
{
    public function rules()
    {
        $brandInfoType = collect(ContactInfoType::cases())->pluck('value')->toArray();

        return [
            'type'        => ['required', 'string', Rule::in($brandInfoType)],
            'title'       => 'required|string|min:3',
            'order'       => 'required|int',
            'brand_id'    => 'required|int|exists:core_brands,id',
            'description' => 'nullable|string|min:3',
            'url'         => 'nullable|url',
            'username'    => 'nullable|string',
        ];
    }
}
