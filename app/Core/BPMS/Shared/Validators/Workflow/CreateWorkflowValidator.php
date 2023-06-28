<?php

namespace App\Core\BPMS\Shared\Validators\Workflow;

use App\Core\BPMS\Shared\Enums\WorkflowType;
use App\Core\General\Contracts\EntityValidator;

class CreateWorkflowValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'workflow' => 'required',
            'name_fa' => 'required|min:3',
            'name_en' => 'required|min:3',
            'allowed_roles' => 'required',
            'allowed_initiators' => 'required',
            'timeout' => 'nullable|numeric',
            'failure_reason' => 'nullable',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!WorkflowType::tryFrom($this->requestData['workflow'])) {
            $this->setError('نوع فرایند نادرست است');
            return true;
        }

        return false;
    }
}
