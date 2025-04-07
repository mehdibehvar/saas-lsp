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

namespace App\Core\Platform\Http\Requests\V3\Client;

use App\Core\Platform\Entities\ClientSetting;
use App\Http\Requests\BaseRequest;
use App\Rules\XssProtection;
use Illuminate\Validation\Rule;

class ClientSettingStoreRequest extends BaseRequest
{
    public function rules(): array
    {
        $clientTable = (new ClientSetting())->getTable();

        return [
            'key'   => [
                'required',
                'string',
                'max:250',
                Rule::unique($clientTable, 'key')->withoutTrashed(),
                new XssProtection()
            ],
            'value' => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'key'   => 'نام کلید',
            'value' => 'مقدار',
        ];
    }
}
