<?php

declare(strict_types=1);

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

namespace App\Core\Media\Http\Requests\V3\Admin;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaStatusEnum;
use App\Http\Requests\BaseRequest;

class StoreFakeMediaRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'file' => ['required', 'file', function ($attribute, $value, $fail) {
                if (strlen($value->getClientOriginalName()) > 50) {
                    $fail($attribute . ' نام فایل نباید بیشتر از 50 حرف باشد.');
                }
            }],
            'collection_name' => ['string', 'in:' . implode(',', MediaCollectionEnum::getValues())],
            'unique_id' => ['required', 'string', 'size:32'],
            'title' => ['string', 'max:191'],
            'status' => ['string', 'in:' . implode(',', MediaStatusEnum::getValues())],
            'key_name' => ['string'],
        ];
    }
}
