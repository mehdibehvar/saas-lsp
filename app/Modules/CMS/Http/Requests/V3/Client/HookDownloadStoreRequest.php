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

namespace App\Modules\CMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class HookDownloadStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'mobile'    => 'required_without:email|nullable|mobile',
            'email'     => 'required_without:mobile|nullable|email',
            'full_name' => 'nullable|string|min:3',
            'new_user'  => 'nullable|in:true',
            'page'      => 'required|url',
        ];
    }
}
