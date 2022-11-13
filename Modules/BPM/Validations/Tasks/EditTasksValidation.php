<?php

namespace Modules\BPM\Validations\Tasks;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Services\Validation\Validation;

class EditTasksValidation implements Validation
{
    private array $requestedData = [];
    private array $errors = [];

    public static function fromRequest(array $data): self
    {
        $editTasksValidation = new self();
        $editTasksValidation->requestedData = $data;
        return $editTasksValidation;
    }

    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestedData, [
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

    public function errors(): array
    {
        return $this->errors;
    }

    public function get(string $key): mixed
    {
        return $this->requestedData[$key] ?? null;
    }

    public function all(): array
    {
        return $this->requestedData;
    }
}
