<?php

namespace App\Core\General\Services\BusinessEvent;

use App\Core\General\Contracts\Events\BusinessEvent;
use Illuminate\Contracts\Support\Arrayable;

class FallbackAction implements Arrayable
{
    public function __construct(
        public string $label,
        public string $event,
    ) {
        if (! class_exists($event) || ! is_subclass_of($event, BusinessEvent::class)) {
            throw new \InvalidArgumentException("Class {$event} does not exist");
        }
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
}
