<?php

namespace App\Core\General\Services\Authentication\Utilities;

use Symfony\Component\HttpFoundation\Response as StatusCode;

class Response
{
    private string $msg;
    private array $data = [];
    private bool $isSuccessful;
    private int $statusCode;

    public static function send(string $msg, int $statusCode, array $data = []): self
    {
        $response = new self();
        $response->msg = $msg;
        $response->statusCode = $statusCode;
        $response->isSuccessful = $statusCode == StatusCode::HTTP_OK;
        $response->data = $data;

        return $response;
    }

    public function getMsg(): string
    {
        return $this->msg;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function isSuccessful(): bool
    {
        return $this->isSuccessful;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
