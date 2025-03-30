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
            'key' => ['required_without:value', 'string', 'max:250', 'unique:' . $clientTable . ',key', new XssProtection()],
            'value' => ['required_without:key', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'key' => 'نام کلید',
            'value' => 'مقدار',
        ];
    }

    public function messages(): array
    {
        return [
            'key.required_without' => 'لطفاً حداقل یکی از فیلدهای «نام کلید» یا «مقدار» را وارد کنید.',
            'value.required_without' => 'لطفاً حداقل یکی از فیلدهای «نام کلید» یا «مقدار» را وارد کنید.',
        ];
    }
}
