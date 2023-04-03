<?php

namespace App\Modules\Support\Validators;

use App\Core\General\Contracts\EntityValidator;

class CommunityValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'slug' => 'required|string|max:256',
            'name_en' => 'required|string|max:256',
            'name_fa' => 'required|string|max:512',
            'icon_code' => 'required|string|max:4096',
            'description' => 'nullable|string',
            'is_active' => 'nullable|in:on',
        ];
    }
}