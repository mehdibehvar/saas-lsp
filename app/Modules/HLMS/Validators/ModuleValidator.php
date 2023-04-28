<?php

namespace App\Modules\HLMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class ModuleValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'course_id' => 'required|numeric|exists:hlms_courses,id',
            'name_en' => 'required|string|max:256',
            'name_fa' => 'required|string|max:512',
            'description' => 'nullable|string',
            'order' => 'required|numeric',
            'is_active' => 'nullable|in:on',
            'payload' => 'nullable',
        ];
    }
}
