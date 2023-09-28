<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;

class UpdateActivationEnrollmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'inactivation_description' => 'required|string',
            'is_active' => 'required|in:0,1',
        ];
    }
}
