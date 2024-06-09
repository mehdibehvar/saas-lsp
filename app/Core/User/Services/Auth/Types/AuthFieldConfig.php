<?php
namespace App\Core\User\Services\Auth\Types;

class AuthFieldConfig
{
    public string $placeholder;
    public string $label;
    public int $min;
    public int $max;
    public array $styles;
    public string $tooltip;
    public bool $require = false;

    public function __construct(string $placeholder, string $label)
    {
        $this->placeholder = $placeholder;
        $this->label       = $label;
    }
}
