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

namespace App\Core\Media\Http\Requests\V3\Client;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaStatusEnum;
use App\Http\Requests\BaseRequest;
use Illuminate\Support\Facades\Auth;

class StoreFakeMediaRequest extends BaseRequest
{
    public function rules()
    {
        $isGuest = !Auth::check();

        return [
            'file'              => 'required|file',
            'collection_name'   => 'string|in:' . implode(',', MediaCollectionEnum::getValues()),
            'unique_id'         => 'required|string|size:32',
            'title'             => 'string|max:191',
            'status'            => 'string|in:' . implode(',', MediaStatusEnum::getValues()),
            'media_custom_rule' => [
                $isGuest ? 'required' : 'sometimes',
                'string'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'media_custom_rule.required' => 'شما اجازه آپلود فایل ندارید، ابتدا لاگین کنید.',
        ];
    }
}
