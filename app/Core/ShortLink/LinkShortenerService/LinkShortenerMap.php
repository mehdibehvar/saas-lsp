<?php

namespace App\Core\ShortLink\LinkShortenerService;

use App\Core\ShortLink\LinkShortenerService\Shorteners\Zaya;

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
