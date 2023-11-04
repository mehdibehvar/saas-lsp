<?php

namespace App\Core\BI\Services\Widgets;

use Illuminate\Support\Arr;

abstract class BaseWidget
{
    abstract public function hasTab(): bool;

    abstract protected function getStructure(): array;

    public function structure(?string $method = null): array
    {
        $structure = $this->getStructure();

        if ($method) {
            $structure = [Arr::first($structure, fn ($item) => $item['method'] === $method)];
        }

        if (! $this->hasTab()) {
            $structure = [$structure];
        }

        return $structure;
    }

    public function transform(array $data): array
    {
        if ($this->hasTab()) {
            $transform['has_tab'] = true;
            $transform['tabs'] = $data;
        } else {
            $transform['has_tab'] = false;
            $transform = $data[0];
        }
        return $transform;
    }
}