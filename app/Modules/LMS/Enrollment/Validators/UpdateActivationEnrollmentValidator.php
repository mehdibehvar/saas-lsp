<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;

class UpdateActivationEnrollmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'inactivation_description' => 'required_if:is_active,0|nullable|string',
            'is_active' => 'required|in:0,1',
        ];
    }

    protected function attributes(): array
    {
        return [
            'is_active' => 'وضعیت',
            'inactivation_description' => 'دلیل غیرفعال‌سازی',
        ];
    }
}
