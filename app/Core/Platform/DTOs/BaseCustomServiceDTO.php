<?php

namespace App\Core\Platform\DTOs;

class BaseCustomServiceDTO
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function all(): array
    {
        return $this->data;
    }
}
