<?php

namespace App\Modules\Organization\Enums;

enum OrganizationSize: string
{
    case PERSONAL = 'personal';
    case SMALL = 'small';
    case MEDIUM = 'medium';
    case LARGE = 'large';
    case ENTERPRISE = 'enterprise';

    public function toPersian(): string
    {
        return match ($this) {
            self::PERSONAL => 'شخصی',
            self::SMALL => 'کوچک',
            self::MEDIUM => 'متوسط',
            self::LARGE => 'بزرگ',
            self::ENTERPRISE => 'خیلی بزرگ',
        };
    }
}
