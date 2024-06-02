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

use App\Core\Brand\Enums\BrandSupervisorType;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class BrandStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'name_fa'              => 'required|string|min:3',
            'name_en'              => 'required|string|min:3',
            'slug'                 => 'required|string|min:3|unique:core_brands,slug',
            'parent_id'            => 'nullable|exists:core_brands,id',
            'city_id'              => 'nullable|exists:location_cities,id',
            'order'                => 'required|int',
//            'logo'                 => 'required',
            'description'          => 'nullable|string|min:10',
            'supervisors'          => 'nullable|array',
            'unique_id'            => 'string|size:32',
            'supervisors.*.user_id'=> 'required|exists:users,id',
            'supervisors.*.type'   => ['required', Rule::enum(BrandSupervisorType::class)],
        ];
    }
}
