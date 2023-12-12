<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rules\RequiredIf;

class FollowupValidator extends EntityValidator
{
    public function rules(): array
    {
        /** @var WorkflowState $state */
        $state = WorkflowState::query()->find($this->get('state'));

        return [
            'channel' => 'required|string|in:'.implode(',', array_column(FollowupChannel::cases(), 'value')),
            'state' => 'required|numeric|exists:bpms_workflow_states,id',
            'result' => 'required|string',
            'success_probability' => 'required|in:'.implode(',', array_column(SuccessProbability::cases(), 'value')),
            'priority' => 'required|in:'.implode(',', array_column(TaskPriority::cases(), 'value')),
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

    public function attributes(): array
    {
        return [
            'failureReason' => 'دلیل شکست'
        ];
    }
}
