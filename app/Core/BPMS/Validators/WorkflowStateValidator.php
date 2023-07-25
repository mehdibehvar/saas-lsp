<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Enums\WorkflowStatePosition;
use App\Core\General\Contracts\EntityValidator;

class WorkflowStateValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => 'required|string|max:256',
            'position' => 'required|in:'.implode(',', array_column(WorkflowStatePosition::cases(), 'value')),
            'color' => 'required|string',
            'docs' => 'nullable|string',
            'max_duration' => 'required|numeric',
            'allowed_owners' => 'required|array',
            'allowed_owners.*' => 'string|exists:hr_positions,name_en',
            'is_active' => 'nullable|in:on',
        ];
    }
}
