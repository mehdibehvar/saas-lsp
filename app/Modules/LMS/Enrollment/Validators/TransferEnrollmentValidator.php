<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;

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
