<?php

namespace App\Core\BPMS\Shared\Validators\Workflow;

use App\Core\General\Contracts\EntityValidator;

class CreateWorkflowValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_fa' => 'required|min:3',
            'name_en' => 'required|min:3',
            'allowed_roles' => 'required',
            'allowed_initiators' => 'required',
            'timeout' => 'nullable|numeric',
            'failure_reason' => 'nullable',
        ];
    }
}
