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

namespace App\Modules\LMS\Product\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;
use App\Modules\LMS\Product\Enums\ProductOpus;
use Illuminate\Validation\Rule;

class ProductOpusUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'score'  => 'required|integer|between:0,10',
            'status' => ['required', Rule::enum(ProductOpus::class)],
        ];
    }
}
