<?php

namespace Modules\BPM\Validators\Tasks;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Services\Contracts\RequestValidator;

class EditTasksValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestData, [
            'owner' => 'required|numeric',
            'fullname' => 'required|fullname',
            'mobile' => 'required|mobile',
            'email' => 'required|email',
            'priority' => 'required',
            'description' => 'required|string|min:10',
            'next_action_date' => 'nullable|datetime',
        ]);

        if ($validation->fails()) {
            $this->errors += $validation->errors()->all();
            return true;
        }

        if ($this->get('next_action_date') && Carbon::now()->gt(Carbon::parse($this->get('next_action_date')))) {
            $this->errors += ['تاریخ پیگیری بعدی در گذشته تنظیم شده است'];
            return true;
        }

        return false;
    }
}
