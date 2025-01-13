<?php

namespace App\Core\General\Services\BusinessEvent;

use Illuminate\Contracts\Support\Arrayable;

class ActionCondition implements Arrayable
{
    public function __construct(
        public readonly string $label,
        public readonly string $inputType,
        private readonly \Closure $callback,
        public readonly array $choices = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'label' => $this->label,
            'input_type' => $this->inputType,
            'callback' => $this->callback,
            'choices' => $this->choices,
        ];
    }

    public function getCallback(): \Closure
    {
        return $this->callback;
    }
}
