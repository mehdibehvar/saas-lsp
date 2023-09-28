<?php

namespace App\Modules\HLMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class LessonValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'module_id' => 'required|numeric|exists:hlms_modules,id',
            'name_en' => 'required|string|max:256',
            'name_fa' => 'required|string|max:512',
            'description' => 'nullable|string',
            'is_active' => 'nullable|in:on',
            'is_published' => 'nullable|in:on',
        ];
    }
}
