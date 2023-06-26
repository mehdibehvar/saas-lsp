<?php

namespace App\Core\BPMS\Shared\Validators\Workflow;

use App\Core\General\Contracts\EntityValidator;

class CreateWorkflowStateValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_en' => 'required|string',
            'name_fa' => 'required|string',
            'color' => 'required',
            'icon' => 'nullable',
            'allowed_roles' => 'required',
            'position_status' => 'required',
            'css_classes' => 'required',
            'is_active' => 'nullable|in:on',
            'timeout' => 'nullable|numeric',
        ];
    }
}
