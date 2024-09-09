<?php

namespace App\Core\BPMS\Http\Requests;

use App\Core\BPMS\Enums\WorkflowType;
use App\Http\Requests\BaseRequest;

class TaskGloballySearchRequest extends BaseRequest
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
