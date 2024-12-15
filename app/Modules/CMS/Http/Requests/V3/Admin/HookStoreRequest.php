<?php

namespace App\Modules\CMS\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;
use App\Modules\CMS\Enums\HookStatus;

class HookStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'slug' => 'required|string|max:255|unique:cms_hooks,slug',
            'title_fa' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|string',
            'banner' => 'nullable|string',
            'persona_id' => 'nullable|exists:personas,id',
            'status' => 'required|string|in:' . implode(',', array_column(HookStatus::cases(), 'value')),
            'fields' => 'nullable|array',
            'views' => 'integer|min:0'
        ];
    }
}
