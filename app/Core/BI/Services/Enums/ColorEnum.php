<?php

namespace App\Core\BI\Services\Enums;

use Illuminate\Support\Arr;

enum ColorEnum: string
{
    case Success = '#059669';
    case Danger = '#dc2626';
    case Primary = '#4040c8';
    case Warning = '#d97706';
    case Blue = '#007bff';
    case Indigo = '#6610f2';
    case Purple = '#6f42c1';
    case Pink = '#e83e8c';
    case Red = '#dc3545';
    case Orange = '#fd7e14';
    case Yellow = '#ffc107';
    case Green = '#28a745';
    case Teal = '#20c997';
    case Cyan = '#17a2b8';
    case White = '#fff';
    case Gray = '#1f2937';
    case Secondary = '#4b5563';
    case Info = '#2563eb';

    public function toCssName(): string
    {
        return str($this->name)->lower()->value();
    }

    public static function shuffle($withWhiteColor = false): array
    {
        $cases = self::cases();
        if (! $withWhiteColor) {
            $cases = Arr::where(self::cases(), fn ($case) => $case !== self::White);
        }
        return Arr::shuffle(Arr::pluck($cases, 'value'));
    }

    public static function list($withWhiteColor = false): array
    {
        $cases = self::cases();
        if (! $withWhiteColor) {
            $cases = Arr::where(self::cases(), fn ($case) => $case !== self::White);
        }
        return Arr::pluck($cases, 'value');
    }
}