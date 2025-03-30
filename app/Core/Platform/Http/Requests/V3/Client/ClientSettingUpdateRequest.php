<?php

namespace App\Core\Platform\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ClientSettingUpdateRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'value' => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'key' => 'کلید تنظیمات',
            'value' => 'مقدار تنظیمات',
        ];
    }
}
