<?php

namespace App\Modules\LMS\Product\Validators\CareerPath;

use App\Core\General\Contracts\EntityValidator;

class SaveCareerPathValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'career_path_id' => 'nullable|exists:lms_career_paths,id',
            'name_fa' => 'required|string|min:3',
            'name_en' => 'required|string|min:3',
            'slug' => 'required|string|unique:lms_career_paths,slug',
            'days_to_complete' => 'required|numeric',
            'is_template' => 'nullable|in:on'
        ];
    }
}
