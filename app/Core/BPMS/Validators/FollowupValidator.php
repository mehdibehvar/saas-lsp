<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\General\Contracts\EntityValidator;

class FollowupValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'channel' => 'required|string|in:'.implode(',', array_column(FollowupChannel::cases(), 'value')),
            'state' => 'required|numeric|exists:bpms_workflow_states,id',
            'result' => 'required|string',
            'success_probability' => 'required|in:'.implode(',', array_column(SuccessProbability::cases(), 'value')),
            'priority' => 'required|in:'.implode(',', array_column(TaskPriority::cases(), 'value')),
            'next_followup_date' => 'required|date',
        ];
    }
}
