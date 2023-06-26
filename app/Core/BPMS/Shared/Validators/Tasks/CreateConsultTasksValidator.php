<?php

namespace App\Core\BPMS\Shared\Validators\Tasks;

use App\Core\General\Contracts\EntityValidator;

class CreateConsultTasksValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'owner_ids' => 'required',
            'min_progress' => 'required',
            'check' => 'required',
        ];
    }
}
