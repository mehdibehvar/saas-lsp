<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\General\Contracts\EntityValidator;

class FollowupReferValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'refer_to_id' => 'required|numeric|exists:users,id',
            'state' => 'required|numeric|exists:bpms_workflow_states,id',
            'success_probability' => 'required|in:'.implode(',', array_column(SuccessProbability::cases(), 'value')),
            'priority' => 'required|in:'.implode(',', array_column(TaskPriority::cases(), 'value')),
            'result' => 'required|string',
            'next_followup_date' => 'required|date',
        ];
    }
}
