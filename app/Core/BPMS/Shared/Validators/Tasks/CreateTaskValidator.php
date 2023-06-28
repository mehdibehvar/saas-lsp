<?php

namespace App\Core\BPMS\Shared\Validators\Tasks;

use App\Core\General\Contracts\EntityValidator;

class CreateTaskValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'entrance_channel_type' => 'required',
            'product_id' => 'required',
            'owner_id' => 'required',
            'full_name' => 'required',
            'mobile' => 'required',
            'email' => 'required',
            'result' => 'nullable',
            'need_tracking' => 'required',
            'next_action_date' => 'required_without:need_tracking',
            'failure_reason' => 'nullable',
            'deadline' => 'nullable|date',
            'workflow' => 'required|exists:bpms_workflows,id',
        ];
    }
}
