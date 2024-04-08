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

namespace App\Modules\LMS\Product\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;
use App\Modules\LMS\Product\Enums\ProductOpus;
use Illuminate\Validation\Rule;

class ProductOpusStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'lms_product_id'=> 'required|exists:lms_products,id',
            'title'         => 'required|string|max:80',
            'description'   => 'required|string|max:1000',
            'media_file' => 'nullable|array',
            'source_file'=> 'nullable|array',
        ];
    }
}
