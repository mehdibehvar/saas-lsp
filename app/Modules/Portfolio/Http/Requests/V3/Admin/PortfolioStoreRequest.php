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

namespace App\Modules\Portfolio\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class PortfolioStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'status'           => 'required|numeric',
            'name'             => 'required|string|min:3',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date',
            'url'              => 'required|url',
            'description'      => 'required',
//            'thumbnail'        => 'required',
//            'video'            => 'required',
            'progress_percent' => 'required|numeric|min:0|max:100',
            'brand_id'         => 'required|numeric|exists:core_brands,id',
            'main_category'    => 'required|numeric',
            'categories'       => 'required|array',
            'tags'             => 'required|array',
            'attributes'       => 'nullable|array',
            'unique_id'        => 'string|size:32'
        ];
    }
}
