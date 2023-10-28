<?php

namespace App\Core\BPMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class FailureReasonValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'reason' => 'required|string|max:2048'
        ];
    }
}
