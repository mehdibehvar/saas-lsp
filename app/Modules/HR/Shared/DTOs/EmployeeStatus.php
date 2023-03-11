<?php

namespace App\Modules\HR\Shared\DTOs;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum EmployeeStatus: string
{
    use EnumHasPersianListTrait;

    case Test = 'test';
    case Hired = 'hired';
    case Exited = 'exited';

    public function toPersian()
    {
        return match($this){
            self::Test => 'تستی',
            self::Hired => 'استخدامی',
            self::Exited => 'خارج شده',
        };
    }
}
