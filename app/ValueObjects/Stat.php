<?php

namespace App\ValueObjects;

use InvalidArgumentException;

class Stat
{
    private string $key;
    private mixed $value;

    private const ALLOWED_TYPES = ['string', 'integer', 'bool' , 'array'];
    private const DISALLOWED_TYPES = [ 'object'];

    public function __construct(string $key, mixed $value)
    {
        $this->validateValueType($value);

        $this->key = $key;
        $this->value = $value;
    }

    private function validateValueType(mixed $value): void
    {
        $type = gettype($value);

        if (in_array($type, self::DISALLOWED_TYPES)) {
            throw new InvalidArgumentException("The value type '{$type}' is disallowed.");
        }

        if (!in_array($type, self::ALLOWED_TYPES)) {
            throw new InvalidArgumentException("The value type '{$type}' is not allowed.");
        }
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getValue(): mixed
    {
        return $this->value;
    }
}
