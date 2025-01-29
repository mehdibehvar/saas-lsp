<?php

namespace App\ValueObjects;

use App\Exceptions\StatsException;

class Stat
{
    private string $key;
    private mixed $value;
    private ?string $icon;

    private const ALLOWED_TYPES = ['string', 'integer', 'bool' , 'array'];
    private const DISALLOWED_TYPES = ['object'];
    public const DEFAULT_ICON = 'si-gear';

    /**
     * @throws StatsException
     */
    public function __construct(string $key, mixed $value)
    {
        $this->validateValueType($value);

        $this->key = $key;
        $this->value = $value;
        $this->icon = $icon ?? self::DEFAULT_ICON;
    }

    /**
     * @throws StatsException
     */
    private function validateValueType(mixed $value): void
    {
        $type = gettype($value);

        if (in_array($type, self::DISALLOWED_TYPES)) {
            throw StatsException::invalidStatType($type);
        }

        if (!in_array($type, self::ALLOWED_TYPES)) {
            throw StatsException::invalidStatType($type);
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

    public function getIcon(): string
    {
        return $this->icon;
    }

    public function getId(): string
    {
        return md5($this->key);
    }
}
