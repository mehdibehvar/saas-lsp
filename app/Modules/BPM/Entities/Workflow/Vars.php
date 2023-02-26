<?php

namespace App\Modules\BPM\Entities\Workflow;

final class Vars
{
    public function __construct(private ?array $vars = null)
    {
    }

    public function getValidations(): ?array
    {
        return $this->vars['validations'] ?? null;
    }
}
