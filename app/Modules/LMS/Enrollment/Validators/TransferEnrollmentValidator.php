<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;

class TransferEnrollmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'email' => 'required|email|exists:users,email',
            'check' => 'required|in:on',
        ];
    }
}
