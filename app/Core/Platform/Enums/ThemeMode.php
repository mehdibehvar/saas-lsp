<?php

namespace App\Core\Platform\Enums;

enum ThemeMode: string
{
    case Dark = 'dark';
    case Light = 'light';

    public function toPersian()
    {
        return match ($this) {
            self::Dark => 'تیره',
            self::Light => 'روشن',
        };
    }
}
