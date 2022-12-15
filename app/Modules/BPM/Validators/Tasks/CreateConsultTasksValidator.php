<?php

namespace Modules\BPM\Validators\Tasks;

use Illuminate\Support\Facades\Validator;
use Core\Contracts\EntityValidator;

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
