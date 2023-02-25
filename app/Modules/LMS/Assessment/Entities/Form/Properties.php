<?php

namespace App\Modules\LMS\Assessment\Entities\Form;

final class Properties
{
    private array $properties;

    public function __construct(array $properties)
    {
        $this->properties = $properties;
    }

    public function printCssStyles(): string
    {
        return $this->properties['css-styles'] ?? '';
    }

    public function printCssClasses(): string
    {
        return $this->properties['css-classes'] ?? '';
    }

    public function hasValidationRoles(): bool
    {
        return !isset($this->properties['validation-roles']);
    }

    public function getValidationRoles(): string
    {
        return $this->properties['validation-roles'] ?? '';
    }

    public function getPlaceholder(): string
    {
        return $this->properties['placeholder'] ?? '';
    }

    public function hasEditable(): bool
    {
        return isset($this->properties['editable']);
    }

    public function isEditable(): bool
    {
        return isset($this->properties['editable']) && $this->properties['editable'] == true;
    }
}
