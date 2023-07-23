<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Enums\WorkflowType;
use App\Core\General\Contracts\EntityValidator;

class WorkflowValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => 'required|string|max:256',
            'max_duration' => 'required|numeric',
            'type' => 'required|in:'.implode(',', array_column(WorkflowType::cases(), 'value')),
            'allowed_initiators' => 'required|array',
            'allowed_initiators.*' => 'string|exists:hr_positions,name_en',
            'workflow_managers' => 'required|array',
            'workflow_managers.*' => 'string|exists:hr_positions,name_en',
        ];
    }
}
