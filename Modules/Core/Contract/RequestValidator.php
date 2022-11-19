<?php

namespace Services\Contracts;

abstract class RequestValidator
{
    protected array $requestData = [];
    protected array $errors = [];

    abstract public function hasErrors(): bool;

    public static function fromRequest(array $data): self
    {
        $requestValidator = new static();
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
}
