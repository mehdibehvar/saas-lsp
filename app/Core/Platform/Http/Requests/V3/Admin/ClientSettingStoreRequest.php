<?php

namespace App\Core\Platform\Http\Requests\V3\Admin;

use App\Core\Platform\Entities\ClientSetting;
use App\Http\Requests\BaseRequest;

class ClientSettingStoreRequest extends BaseRequest
{
    public function rules(): array
    {
        $clientTable = (new ClientSetting())->getTable();

        return [
            'key' => ['required','string','max:250','unique:'.$clientTable.',key'],
            'value' => ['required','string'],
        ];
    }
}
