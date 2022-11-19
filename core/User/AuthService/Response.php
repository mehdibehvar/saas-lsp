<?php

namespace Services\User\AuthService;

use Modules\User\Entities\User;

class Response
{
    public function __construct(private string $msg, private int $statusCode, private array $data)
    {
    }

    public function getMsg(): string
    {
        return $this->msg;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getData(): array
    {
        return $this->data;
    }
}
