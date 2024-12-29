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

namespace App\Modules\CMS\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class PostsSeriesStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'post_id'   => 'required|exists:cms_posts,id',
            'series_id' => 'required|exists:cms_series,id',
        ];
    }

    public function messages()
    {
        return [
            'post_id.required'   => 'پست مورد نظر را انتخاب کنید.',
            'post_id.exists'     => 'پست مورد نظر وجود ندارد.',
            'series_id.required' => 'سری مورد نظر را انتخاب کنید.',
            'series_id.exists'   => 'سری مورد نظر وجود ندارد.',
        ];
    }
}
