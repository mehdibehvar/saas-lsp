<?php
declare (strict_types = 1);

namespace App\Core\User\Services\Auth\Types;

class InputFieldConfig
{
    public string $label;
    public string $placeholder;
    public ?string $tooltip;

    public function __construct(string $label, string $placeholder, ?string $tooltip = null)
    {
        $this->label       = $label;
        $this->placeholder = $placeholder;
        $this->tooltip     = $tooltip;
    }
}
