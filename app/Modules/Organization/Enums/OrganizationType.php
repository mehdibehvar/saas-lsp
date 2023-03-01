<?php

namespace App\Modules\Organization\Enums;

enum OrganizationType: string
{
    case ORGANIZATION = 'organization';
    case DEPARTMENT = 'department';

    public function toPersian()
    {
        return match ($this) {
            self::ORGANIZATION => 'سازمان',
            self::DEPARTMENT => 'دپارتمان',
        };
    }
}
