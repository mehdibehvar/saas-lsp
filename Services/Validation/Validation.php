<?php

namespace Services\Validation;

interface Validation
{
    public function hasErrors();

    public function errors();

    public function get(string $key): mixed;

    public function all(): array;
}
