<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rules\Unique;

class WorkflowValidator extends EntityValidator
{
    public function rules(): array
    {
        /** @var Workflow|null $workflow */
        $workflow = request()->route('workflow');

        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => [
                'required', 'string', 'max:256',
                (new Unique('bpms_workflows', 'name_en'))->ignore($workflow?->id)->whereNull('deleted_at')
            ],
            'max_duration' => 'required|numeric',
            'type' => 'required|in:' . implode(',', array_column(WorkflowType::cases(), 'value')),
            'allowed_initiators' => 'nullable|array',
            'allowed_initiators.*' => 'string|exists:hr_positions,name_en',
            'workflow_manager' => 'required|numeric|exists:users,id',
            'merge_finals_in_one_column' => 'nullable|in:on',
            'prevent_duplicates' => 'nullable|in:on',
            'unique_id' => 'string|size:36',
        ];
    }

    public function attributes(): array
    {
        return [
            'allowed_initiators' => 'ایجاد کنندگان مجاز',
            'workflow_manager' => 'مدیر فرایند',
            'name_en' => 'نام',
        ];
    }
}
