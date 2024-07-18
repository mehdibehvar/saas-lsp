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

namespace App\Core\User\Http\Requests\Web;

use App\Http\Requests\BaseRequest;

class CreateResumeRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'avatar_url'        => 'nullable',
            'full_name'         => 'nullable|string',
            'position'          => 'nullable|string',
            'mobile'            => 'nullable|mobile',
            'landline_number'   => 'nullable|string',
            'email'             => 'nullable|email',
            'address'           => 'nullable|string',
            'whatsapp'          => 'nullable|string',
            'telegram'          => 'nullable|string',
            'github'            => 'nullable|string',
            'dribble'           => 'nullable|string',
            'gitlab'            => 'nullable|string',
            'linkedin'          => 'nullable|string',
            'x'                 => 'nullable|string',
            'instagram'         => 'nullable|string',
            'website'           => 'nullable|string',
            'description'       => 'nullable|string',
            'short_description' => 'nullable|string',
        ];
    }
}
