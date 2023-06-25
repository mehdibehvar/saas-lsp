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
            'icon' => 'required',
            'allowed_roles' => 'required|array',
            'position_status' => 'required|array',
            'css_classes' => 'required',
            'is_active' => 'nullable|in:on',
            'timeout' => 'nullable|numeric',
        ];
    }
}
