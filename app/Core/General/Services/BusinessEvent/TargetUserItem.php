<?php

namespace App\Core\General\Services\BusinessEvent;

use Illuminate\Contracts\Support\Arrayable;

class TargetUserItem implements Arrayable
{
    public function __construct(
        public readonly string $label,
        private readonly \Closure $callback,
    ) {
    }

    public function toArray(): array
    {
        return [
            'label' => $this->label,
            'callback' => $this->callback,
        ];
    }

    public function getCallback(): \Closure
    {
        return $this->callback;
    }
}
