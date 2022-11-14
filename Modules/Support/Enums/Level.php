<?php

namespace Modules\Support\Enums;

enum Level: int
{
    case JUNIOR = 1;

    case MEDIOR = 2;

    case SENIOR = 3;

    public function toPersian(): string
    {
        return match ($this) {
            self::JUNIOR => 'Junior',
            self::MEDIOR => 'Medior',
            self::SENIOR => 'Senior',
        };
    }
}
