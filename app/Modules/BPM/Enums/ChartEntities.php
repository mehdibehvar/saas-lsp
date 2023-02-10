<?php

namespace App\Modules\BPM\Enums;

enum ChartEntities: string
{
    case User = 'Core\User\Entities\User';
    case Task = 'Modules\BPM\Entities\Task';
    case Post = 'Modules\CMS\Entities\Post';
    case Topic = 'Modules\Support\Entities\Topic';
//    case Accounting = 'Core\User\Entities\User';
//    case HR = 'Core\User\Entities\User';
//    case LMS = 'Core\User\Entities\User';
//    case Marketing = 'Core\User\Entities\User';
//    case Saleflow = 'Core\User\Entities\User';

    public function toPersian(): string
    {
        return match ($this) {
            self::User => 'کابران',
            self::Task => 'تسک ها',
            self::Post => 'پست ها',
            self::Topic => 'تاپیک ها',
        };
    }
}
