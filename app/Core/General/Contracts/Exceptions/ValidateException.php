<?php

namespace App\Core\General\Contracts\Exceptions;
use Illuminate\Http\Response as HttpResponse;
class ValidateException extends BusinessException
{
    protected array $errors;
    protected int $statusCode = HttpResponse::HTTP_UNPROCESSABLE_ENTITY;

    public function __construct(array $errors,int $statusCode)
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
