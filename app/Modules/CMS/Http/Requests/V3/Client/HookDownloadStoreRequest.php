<?php

namespace App\Modules\CMS\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class HookDownloadStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'mobile' => 'nullable|mobile',
            'email' => 'nullable|email',
            'full_name' => 'nullable|string|min:3',
            'new_user' => 'nullable|in:true',
            'page' => 'required|url',
        ];
    }
}
