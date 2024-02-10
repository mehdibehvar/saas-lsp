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

namespace App\Core\Brand\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class BrandStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'name_fa'     => 'required|string|min:3',
            'name_en'     => 'required|string|min:3',
            'slug'        => 'required|string|min:3|unique:core_brands,slug',
            'order'       => 'required|int',
            'logo'        => 'required',
            'description' => 'nullable|string|min:10',
        ];
    }
}
