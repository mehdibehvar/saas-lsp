<?php

namespace App\Modules\HLMS\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\HLMS\Entities\Course;
use Illuminate\Validation\Rule;

class EnrollmentValidator extends EntityValidator
{
    public function rules(): array
    {
        $enrollment = request()->route('enrollment');

        return [
            'user_id' => 'required|exists:users,id',
            'course_id' => [
                'required', 'exists:hlms_courses,id',
                Rule::unique('lms_enrollments', 'entity_id')
                    ->where('entity_type', 'hlms_courses')
                    ->where('user_id', $this->get('user_id'))
                    ->ignore($enrollment->id ?? null)
            ],
            'pay_amount' => 'required|numeric',
            'payload' => 'nullable',
            'is_active' => 'nullable|in:on',
        ];
    }
}
