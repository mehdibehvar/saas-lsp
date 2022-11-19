<?php

namespace Modules\BPM\Validators\Tasks;

use Illuminate\Support\Facades\Validator;
use Services\Contracts\RequestValidator;

class CreateConsultTasksValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestData, [
            'product_id' => 'required|exists:products,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'owner_ids' => 'required',
            'min_progress' => 'required',
            'check' => 'required',
        ]);

        if ($validation->fails()) {
            $this->errors += $validation->errors()->all();
            return true;
        }

        return false;
    }
}
