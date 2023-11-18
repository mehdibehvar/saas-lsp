<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\General\Contracts\EntityValidator;

class WorkflowVariableValidator extends EntityValidator
{
    public function rules(): array
    {
        /* @var Workflow $workflow */
        $workflow = request()->route('workflow');

        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => 'required|string|max:256',
            'type' => 'required|in:' . implode(',', array_column(WorkflowVariablesType::cases(), 'value')),
            'state_id' => 'nullable|in:' . implode(',', $workflow->states->pluck('id')->toArray()),
            'validation' => 'required|string|max:256',
            'description' => 'nullable|string',
            'payload' => 'nullable|array',
            'direction' => 'nullable|in:ltr,rtl',
            'display_in_client_form' => 'nullable|in:on',
            'is_key' => 'nullable|in:on',
        ];
    }
}
