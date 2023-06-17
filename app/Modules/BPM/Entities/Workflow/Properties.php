<?php

namespace App\Modules\BPM\Entities\Workflow;

final class Properties
{
    private $properties;

    public function __construct($properties)
    {
        $this->properties = $properties;
    }

    public function getCssClasses(): ?string
    {
        return $this->properties['css-classes'] ?? null;
    }
}
