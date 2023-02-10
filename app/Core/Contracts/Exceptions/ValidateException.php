<?php

namespace App\Core\Contracts\Exceptions;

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
}
