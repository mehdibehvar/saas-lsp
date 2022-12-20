<?php

namespace Modules\BPM\Validators\Workflow;

use Core\Contracts\EntityValidator;

class CreateWorkflowValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_fa' => 'required|min:3|unique:bpm_workflows,name_fa',
            'name_en' => 'required|min:3|unique:bpm_workflows,name_en',
            'allowed_roles' => 'required',
            'allowed_initiators' => 'required',
            'deadline' => 'nullable|numeric',
        ];
    }
}
