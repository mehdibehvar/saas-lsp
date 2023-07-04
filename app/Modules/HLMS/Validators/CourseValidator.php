<?php

namespace App\Modules\HLMS\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\HLMS\Enums\CourseStatus;
use Illuminate\Validation\Rule;

class CourseValidator extends EntityValidator
{
    public function rules(): array
    {
        $course = request()->route('course');

        return [
            'slug' => ['required', 'max:256', Rule::unique('hlms_courses', 'slug')->ignore($course->id ?? null)],
            'name_en' => 'required|string|max:256',
            'name_fa' => 'required|string|max:512',
            'description' => 'nullable|string',
            'teachers' => 'nullable|array',
            'teachers.*' => 'numeric|exists:users,id',
            'price' => 'nullable|numeric',
            'status' => 'required|in:'.implode(',', array_column(CourseStatus::cases(), 'value')),
            'is_sequential' => 'nullable|in:on',
        ];
    }
}
