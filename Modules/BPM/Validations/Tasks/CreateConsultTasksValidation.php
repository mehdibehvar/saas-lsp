<?php

namespace Modules\BPM\Validations\Tasks;

use Illuminate\Support\Facades\Validator;
use Services\Validation\Validation;

class CreateConsultTasksValidation implements Validation
{
    private array $requestData = [];
    private array $errors = [];

    public static function fromRequest(array $data): self
    {
        $createConsultTasksValidation = new self();
        $createConsultTasksValidation->requestData = $data;
        return $createConsultTasksValidation;
    }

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
