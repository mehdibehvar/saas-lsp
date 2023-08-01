<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\General\Contracts\EntityValidator;

class ReferValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'refer_to_id' => 'required|numeric|exists:users,id',
            'state' => 'required|numeric|exists:bpms_workflow_states,id',
            'result' => 'required|string',
            'next_followup_date' => 'required|date|after_or_equal:today',
        ];
    }
}
