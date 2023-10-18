<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Enums\WorkflowType;
use App\Core\General\Contracts\EntityValidator;

class TaskGloballySearchValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required|in:' . implode(',', array_column(WorkflowType::cases(), 'value')),
            's' => 'required|string'
        ];
    }

    public function messages(): array
    {
        return [
            's.required' => 'برای جستجو تایپ کنید!'
        ];
    }
}
