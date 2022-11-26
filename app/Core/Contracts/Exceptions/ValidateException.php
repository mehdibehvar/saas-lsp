<?php

namespace Core\Contracts\Exceptions;

use RuntimeException;

class ValidateException extends RuntimeException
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
