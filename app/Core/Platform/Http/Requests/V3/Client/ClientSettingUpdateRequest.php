<?php

namespace App\Core\Platform\Http\Requests\V3\Client;

use App\Core\Platform\Entities\ClientSetting;
use App\Http\Requests\BaseRequest;
use App\Rules\XssProtection;

class ClientSettingUpdateRequest extends BaseRequest
{
    public function rules(): array
    {
        $clientTable = (new ClientSetting())->getTable();

        return [
            'key' => ['required', 'string', 'max:250', 'unique:' . $clientTable . ',key', new XssProtection()],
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
