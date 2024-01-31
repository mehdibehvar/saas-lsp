<?php

namespace App\Core\Notify\Services\InstantNotify\DTOs;

class BundleDto
{
    public function __construct(
        private readonly int $size,
        private readonly int $delay,
    ) {
    }

    public function getSize(): int
    {
        return $this->size;
    }

    public function getDelay(): int
    {
        return $this->delay;
    }
}
