<?php

namespace Modules\BPM\Validators\Tasks;

use Illuminate\Support\Facades\Validator;
use Services\Contracts\RequestValidator;

class TransferTasksValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestData, [
            'from_owner' => 'required|numeric',
            'to_owner' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'workflow' => 'required',
            'check' => 'required|numeric',
        ]);

        if ($validation->fails()) {
            $this->errors += $validation->errors()->all();
            return true;
        }

        return false;
    }
}
