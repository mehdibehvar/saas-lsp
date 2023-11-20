<?php

namespace App\Core\BI\Services\Enums;

enum TableActionEnum: string
{
    case Ajax = 'ajax';
    case Redirect = 'redirect';
    case Tooltip = 'tooltip';

    public function ajaxColumn(string $icon, string $url): array
    {
        $type = self::Ajax->value;
        return compact('type', 'icon', 'url');
    }

    public function redirectColumn(string $icon, string $url, string $text = null): array
    {
        $type = self::Redirect->value;
        return compact('type', 'icon', 'url', 'text');
    }

    public function tooltipColumn(string $tooltip, string $text): array
    {
        $type = self::Tooltip->value;
        return compact('type', 'tooltip', 'text');
    }
}