<?php

namespace App\Core\Platform\Enums;

enum ThemeMode: string
{
    case Light = 'light';
    case Dark = 'dark';

    public function toPersian()
    {
        return match ($this) {
            self::Dark => 'تیره',
            self::Light => 'روشن',
        };
    }

    public function isDark()
    {
        return $this == self::Dark;
    }
}
