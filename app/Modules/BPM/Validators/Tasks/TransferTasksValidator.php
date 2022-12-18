<?php

namespace Modules\BPM\Validators\Tasks;

use Illuminate\Support\Facades\Validator;
use Core\Contracts\EntityValidator;

class TransferTasksValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'from_owner' => 'required|numeric',
            'to_owner' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'workflow' => 'required',
            'check' => 'required|numeric',
        ];
    }
}
