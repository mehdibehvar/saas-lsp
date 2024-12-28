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

class PostsSeriesUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'id'       => 'required|exists:cms_posts_series,id',
            'newIndex' => 'required|integer',
            'oldIndex' => 'required|integer',
        ];
    }

    public function messages()
    {
        return [
            'id.required' => 'ایدی باید وارد شود.',
            'id.exists'   => 'ایدی وارد شده وجود ندارد.',
            'newIndex.required' => 'ایندکس جدید باید وارد شود.',
            'newIndex.integer'  => 'ایندکس جدید باید عدد باشد.',
            'oldIndex.required' => 'ایندکس قدیمی باید وارد شود.',
            'oldIndex.integer'  => 'ایندکس قدیمی باید عدد باشد.',
        ];
    }
}
