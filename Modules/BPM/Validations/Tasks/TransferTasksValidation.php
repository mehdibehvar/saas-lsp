<?php

namespace Modules\BPM\Validations\Tasks;

use Illuminate\Support\Facades\Validator;
use Services\Validation\Validation;

class TransferTasksValidation implements Validation
{
    private array $requestData = [];
    private array $errors = [];

    public static function fromRequest(array $data): self
    {
        $transferTasksValidation = new self();
        $transferTasksValidation->requestData = $data;
        return $transferTasksValidation;
    }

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

    public function errors(): array
    {
        return $this->errors;
    }

    public function get(string $key): mixed
    {
        return $this->requestData[$key] ?? null;
    }

    public function all(): array
    {
        return $this->requestData;
    }
}
