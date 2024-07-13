<?php

namespace App\Modules\HLMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class SectionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'lesson_id' => 'required|numeric|exists:hlms_lessons,id',
            'name_en' => 'required|string|max:256',
            'name_fa' => 'nullable|string|max:512',
            'content' => 'required|string',
            'is_active' => 'nullable',
            'unique_id' => 'string|size:32'
        ];
    }
}
