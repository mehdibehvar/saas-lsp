<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Enums\TaskPriority;
use App\Core\General\Contracts\EntityValidator;

class TaskValidator extends EntityValidator
{
    public function rules(): array
    {
        $entityType = $this->get('entity_type');

        return [
            'owner' => 'required|numeric|exists:users,id',
            'priority' => 'nullable|string|in:'.implode(',', array_column(TaskPriority::cases(), 'value')),
            'next_followup_date' => 'nullable|date',
            'description' => 'nullable|max:512',
            'entity_type' => 'required|string|in:lms_products,hlms_courses,shop_products,survey_answersheets',
            'entity_id' => "required|numeric|exists:$entityType,id",
            'full_name' => 'required|string|max:128',
            'mobile' => ['required','string','max:16', 'regex:/09[\d]{9}/'],
            'email' => 'nullable|email|max:255',
            'variable_values' => 'nullable|array',
            'state' => 'required|numeric|exists:bpms_workflow_states,id',
        ];
    }

    public function messages(): array
    {
        return [
            'mobile.regex' => 'موبایل وارد شده معتبر نمی باشد. (حتما با صفر شروع شود)'
        ];
    }
}
