<?php

namespace App\Core\ShortLink\Services\LinkShortener;

use App\Core\ShortLink\Services\LinkShortener\Shorteners\Zaya;

enum LinkShortenerMap: string
{
    case Zaya = 'zaya';

    public function getClass()
    {
        return match ($this) {
            self::Zaya => Zaya::class
        };
    }
}
