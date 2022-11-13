<?php

namespace Services\Validation;

interface Validation
{
    public function hasErrors(): bool;

    public function errors(): array;

    public function get(string $key): mixed;

    public function all(): array;
}
