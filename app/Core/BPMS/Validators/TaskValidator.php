<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\General\Contracts\EntityValidator;

class TaskValidator extends EntityValidator
{
    public function rules(): array
    {
        $entityType = $this->get('entity_type');
        $emailRule = setting('crm_has_email_field', false) ? 'required' : 'nullable';
        /* @var Workflow $workflow */
        $workflow = request()->route('workflow');

        return array_merge(
            [
                'owner' => 'required|numeric|exists:users,id',
                'priority' => 'required|string|in:' . implode(',', array_column(TaskPriority::cases(), 'value')),
                'next_followup_date' => 'required|date',
                'description' => 'nullable|max:512',
                'entity_type' => 'required|string|in:lms_products,hlms_courses,shop_products,survey_answersheets',
                'entity_id' => "required|numeric|exists:$entityType,id",
                'full_name' => 'required|string|max:128',
                'mobile' => 'required|mobile',
                'email' => "$emailRule|email|max:255",
                'state' => 'required|numeric|exists:bpms_workflow_states,id',
                'variable_values' => 'nullable|array',
            ],
             $workflow->variablesValidation('variable_values.')
        );
    }

    public function messages(): array
    {
        /* @var Workflow $workflow */
        $workflow = request()->route('workflow');

        return $workflow->errorMessagesVariablesValidation('variable_values.');
    }
}
