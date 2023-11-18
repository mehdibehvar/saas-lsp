<?php

namespace App\Core\BI\Services\Types;

use Illuminate\Support\Collection;

abstract class BaseType
{
    protected array $options = [];

    protected function setOption(array|Collection $options = []): void
    {
        if ($options instanceof Collection) {
            $options = $options->toArray();
        }

        $this->options = array_replace_recursive($this->options, $options);
    }

    public function getOptions(): array
    {
        return $this->options;
    }
}