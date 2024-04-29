<?php

namespace App\Core\General\Contracts\Exceptions;

class ValidateException extends BusinessException
{
    protected array $errors;
    protected int $statusCode;

    public function __construct(array $errors,$statusCode)
    {
        $this->errors = $errors;
        $this->statusCode = $statusCode;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getSatusCode(): int
    {
        return $this->statusCode;
    }

    public function firstError(): string
    {
        return collect(reset($this->errors))->first();
    }
}
