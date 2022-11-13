<?php

namespace Modules\BPM\Validations\Tasks;

use App\Utilities\ResponseFactory;
use Illuminate\Support\Facades\Validator;
use Services\Validation\Validation;

class CreateSaleTasksValidation implements Validation
{
    private array $requestData = [];
    private array $errors = [];

    public static function fromRequest(array $data): self
    {
        $createSaleTasksValidation = new self();
        $createSaleTasksValidation->requestData = $data;
        return $createSaleTasksValidation;
    }

    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestData, [
            'src_product_id' => 'required|numeric|exists:products,id',
            'dst_product_id' => 'required|numeric|exists:products:id',
            'owner_ids' => 'required',
            'check' => 'required|numeric'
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
