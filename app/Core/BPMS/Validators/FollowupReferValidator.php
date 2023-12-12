<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rules\RequiredIf;

class FollowupReferValidator extends EntityValidator
{
    public function rules(): array
    {
        /** @var WorkflowState $state */
        $state = WorkflowState::query()->find($this->get('state'));

        return [
            'refer_to_id' => 'required|numeric|exists:users,id',
            'state' => 'required|numeric|exists:bpms_workflow_states,id',
            'success_probability' => 'required|in:'.implode(',', array_column(SuccessProbability::cases(), 'value')),
            'priority' => 'required|in:'.implode(',', array_column(TaskPriority::cases(), 'value')),
            'result' => 'required|string',
            'next_followup_date' => [
                'nullable',
                new RequiredIf(fn() => !in_array(
                    $state->position,
                    array_merge(StatePosition::finalFailed(), [StatePosition::FinalSuccess])
                )),
                'date'
            ],
            'failureReason' => [
                'nullable',
                new RequiredIf(fn() => in_array($state->position, StatePosition::finalFailed())),
                'numeric',
                'exists:bpms_workflow_failure_reasons,id'
            ]
        ];
    }
}
