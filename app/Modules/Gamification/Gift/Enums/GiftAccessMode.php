<?php

namespace App\Modules\Gamification\Gift\Enums;

enum GiftAccessMode: string
{
    case ORGANIZATION = 'organization';
    case PUBLIC = 'public';

    public function isPublic()
    {
        return $this == self::PUBLIC;
    }

    public function isOrganization()
    {
        return $this == self::ORGANIZATION;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::ORGANIZATION => 'درون سازمانی',
            self::PUBLIC => 'عمومی',
        };
    }

    public function toIcon(): string
    {
        return match ($this) {
            self::ORGANIZATION => 'si-flag-r',
            self::PUBLIC => 'si-infinity-r',
        };
    }
}
