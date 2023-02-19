<?php

namespace App\Modules\Gamification\Unit\Enums;

enum UnitType: string
{
    case COIN = 'coin';
    case POINT = 'point';

    public function isCoin()
    {
        return $this == self::COIN;
    }

    public function isPoint()
    {
        return $this == self::POINT;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::COIN => 'سکه',
            self::POINT => 'امتیاز',
        };
    }

    public function toIcon(): string
    {
        return match ($this) {
            self::COIN => 'si-dollar-circle',
            self::POINT => 'si-award-r',
        };
    }

    public function toClass(): string
    {
        return match ($this) {
            self::COIN => 'text-success',
            self::POINT => 'text-warning',
        };
    }
}
