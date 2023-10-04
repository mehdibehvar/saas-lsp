<?php

namespace App\Core\General\Contracts\Exceptions;

class ValidateException extends BusinessException
{
    protected array $errors;

    public function __construct(array $errors)
    {
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function firstError(): string
    {
        return collect(reset($this->errors))->first();
    }
}
