<?php

namespace Core\Contracts;

use Illuminate\Support\Facades\Validator;

abstract class RequestValidator
{
    protected array $requestData = [];

    protected array $errors = [];

    protected Validator $validator;

    public function __construct()
    {
        $this->validator = new Validator;
    }

    abstract public function hasErrors(): bool;

    public static function fromRequest(array $data): self
    {
        $requestValidator = new static;
        $requestValidator->requestData = $data;

        return $requestValidator;
    }

    public function all(): array
    {
        return $this->requestData;
    }

    public function get(string $key): mixed
    {
        return $this->requestData[$key] ?? null;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function only(array $keys): array
    {
        $data = [];

        foreach ($keys as $key) {
            $data[$key] = $this->requestData[$key] ?? null;
        }

        return $data;
    }
}
