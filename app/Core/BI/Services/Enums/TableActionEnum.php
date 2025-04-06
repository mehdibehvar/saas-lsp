<?php

namespace App\Core\BI\Services\Enums;

enum TableActionEnum: string
{
    case Ajax = 'ajax';
    case Redirect = 'redirect';
    case Tooltip = 'tooltip';
    case Avatar = 'avatar';

    private function buildColumn(array $data): array
    {
        return array_merge(['type' => $this->value], array_filter($data, fn($value) => $value !== null));
    }

    private function validateNotEmpty(string $field, string $value, string $columnType): void
    {
        if (empty($value)) {
            throw new \InvalidArgumentException("$field is required for $columnType column.");
        }
    }

    public function ajaxColumn(string $icon, string $url): array
    {
        $this->validateNotEmpty('Icon', $icon, 'Ajax');
        $this->validateNotEmpty('URL', $url, 'Ajax');
        return $this->buildColumn(compact('icon', 'url'));
    }

    public function redirectColumn(string $icon, string $url, ?string $text = null): array
    {
        $this->validateNotEmpty('Icon', $icon, 'Redirect');
        $this->validateNotEmpty('URL', $url, 'Redirect');
        return $this->buildColumn(compact('icon', 'url', 'text'));
    }

    public function tooltipColumn(string $tooltip, string $text): array
    {
        $this->validateNotEmpty('Tooltip', $tooltip, 'Tooltip');
        $this->validateNotEmpty('Text', $text, 'Tooltip');
        return $this->buildColumn(compact('tooltip', 'text'));
    }

    public function avatarColumn(string $url, string $tooltip, string $title): array
    {
        $this->validateNotEmpty('URL', $url, 'Avatar');
        $this->validateNotEmpty('Tooltip', $tooltip, 'Avatar');
        $this->validateNotEmpty('Title', $title, 'Avatar');
        return $this->buildColumn(compact('url', 'tooltip', 'title'));
    }

    public function validateColumnData(array $data): void
    {
        $requiredFields = match ($this) {
            self::Ajax => ['icon', 'url'],
            self::Redirect => ['icon', 'url'],
            self::Tooltip => ['tooltip', 'text'],
            self::Avatar => ['url', 'tooltip', 'title'],
        };

        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException("Field '$field' is required for {$this->value} column.");
            }
        }
    }
}