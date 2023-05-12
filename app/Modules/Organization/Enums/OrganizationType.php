<?php

namespace App\Modules\Organization\Enums;

enum OrganizationType: string
{
    case Organization = 'organization';
    case Department = 'department';
    case Branch = 'branch';
    case Affiliate = 'affiliate';
    case Brand = 'برند';

    public function toPersian()
    {
        return match ($this) {
            self::Organization => 'سازمان',
            self::Department => 'دپارتمان',
            self::Branch => 'شعبه',
            self::Affiliate => 'نماینده فروش',
            self::Brand => 'برند',
        };
    }
}
