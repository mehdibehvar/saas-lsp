<?php

namespace App\Core\BPMS\Services\TaskSearch;

enum SearchType: int
{
    case LOCALLY = 1;
    case GLOBALLY = 2;

    public function toPersian(): string
    {
        return match ($this) {
            self::LOCALLY => 'جستجوی لوکال',
            self::GLOBALLY => 'جستجوی گلوبالی',
        };
    }

    public function isGlobally(): bool
    {
        return $this === self::GLOBALLY;
    }
}
