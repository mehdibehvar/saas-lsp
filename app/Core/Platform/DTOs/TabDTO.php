<?php

namespace App\Core\Platform\DTOs;

class TabDTO
{
    public array $settings;
    public array $tab;

    public function __construct(array $settings, array $tab)
    {
        $this->settings = $settings;
        $this->tab = $tab;
    }

    public function getSlug(): string
    {
        return $this->tab['slug'];
    }

    public function getTitle(): string
    {
        return $this->tab['title'];
    }

    public function getIcon(): string
    {
        return $this->tab['icon'] ?? 'si-gear-2';
    }

    public function isActive(): bool
    {
        return $this->tab['isActive'] ?? false;
    }
    public function hasSettings(): bool
    {
        return !empty($this->settings);
    }

    public function hasView(): bool
    {
        return collect($this->settings)->contains(fn ($setting) => !empty($setting['view']));
    }

    public function getViews(): array
    {
        return array_filter($this->settings, fn ($setting) => !empty($setting['view']));
    }
}
