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
use App\Http\Requests\BaseRequest;

class IndexMediaRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'collection_name' => 'string|in:' . implode(',', MediaCollectionEnum::getValues()),
        ];
    }
}
