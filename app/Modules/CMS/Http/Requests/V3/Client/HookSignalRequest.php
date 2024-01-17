<?php

namespace App\Modules\CMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseSignalRequest;

class HookSignalRequest extends BaseSignalRequest
{
    public function rules()
    {
        return [
            'type' => ['required', 'in:view'],
            'value' => ['integer'],
            'url' => 'nullable|url',
        ];
    }
}
