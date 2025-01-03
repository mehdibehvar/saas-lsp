<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

abstract class BaseCustomCollection extends Collection
{
    protected string $expectedClass;

    public function __construct(array $items = [])
    {
        $this->setExpectedClass();
        parent::__construct(
            $this->validateItems($items)
        );
    }

    public static function empty(): self
    {
        return new static();
    }

    abstract protected function setExpectedClass(): void;

    protected function validateItems(array $items): array
    {
        if (empty($items)) {
            return [];
        }

        return array_map([$this, 'validateItem'], $items);
    }

    protected function validateItem($item)
    {
        if (! is_a($item, $this->expectedClass)) {
            throw new \InvalidArgumentException(
                "Each item must be an instance of {$this->expectedClass}."
            );
        }

        return $item;
    }

    public function offsetSet($key, $value): void
    {
        $this->validateItem($value);
        parent::offsetSet($key, $value);
    }

    public function add($value): static
    {
        $this->validateItem($value);

        return parent::add($value);
    }

    public function put($key, $value): static
    {
        $this->validateItem($value);

        return parent::put($key, $value);
    }

    public function push(...$values): static
    {
        $this->validateItems($values);

        return parent::push($values);
    }

    public function combine($values): static
    {
        $this->validateItems($values);

        return parent::combine($values);
    }

    public function union($items): static
    {
        $this->validateItems($items);

        return parent::union($items);
    }

    public function merge($items): static
    {
        $this->validateItems($items);

        return parent::merge($items);
    }

    public function mergeRecursive($items): static
    {
        $this->validateItems($items);

        return parent::mergeRecursive($items);
    }

    public function zip($items): static
    {
        $this->validateItems($items);

        return parent::zip($items);
    }

    public function replace($items): static
    {
        $this->validateItems($items);

        return parent::replace($items);
    }

    public function replaceRecursive($items): static
    {
        $this->validateItems($items);

        return parent::replaceRecursive($items);
    }
}
