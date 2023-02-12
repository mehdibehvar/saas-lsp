<?php

namespace App\Modules\BPM\Enums;

enum ChartEntities: string
{
    case User = 'App\Core\User\Entities\User';
    case Task = 'App\Modules\BPM\Entities\Task';
    case Post = 'App\Modules\CMS\Entities\Post';
    case Topic = 'App\Modules\Support\Entities\Topic';
//    case Accounting = 'App\Core\User\Entities\User';
//    case HR = 'App\Core\User\Entities\User';
//    case LMS = 'App\Core\User\Entities\User';
//    case Marketing = 'App\Core\User\Entities\User';
//    case Saleflow = 'App\Core\User\Entities\User';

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
