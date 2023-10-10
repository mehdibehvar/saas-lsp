<?php

namespace App\Core\BPMS\TaskDispatcherService;

use App\Core\BPMS\TaskDispatcherService\Dispatchers\LastFollowerInTheLastMonth;
use App\Core\BPMS\TaskDispatcherService\Dispatchers\LastFollowerInTheLastWeek;
use App\Core\BPMS\TaskDispatcherService\Dispatchers\MostIdleEmployee;
use App\Core\BPMS\TaskDispatcherService\Dispatchers\Random;

enum Dispatchers: string
{
    case LastFollowerInTheLastMonth = 'last_follower_in_the_last_month';
    case LastFollowerInTheLastWeek = 'last_follower_in_the_last_week';
    case MostIdleEmployee = 'most_idle_employee';
    case Random = 'random';

    public function isDefault()
    {
        return $this == self::MostIdleEmployee;
    }

    public function toPersian()
    {
        return match ($this) {
            self::LastFollowerInTheLastMonth => 'آخرین فرد پیگیری کننده در یک ماه اخیر',
            self::LastFollowerInTheLastWeek => 'آخرین فرد پیگیری کننده در یک هفته اخیر',
            self::MostIdleEmployee => 'خلوت ترین فرد',
            self::Random => 'توزیع رندم',
        };
    }

    public function getClass()
    {
        return match ($this) {
            self::LastFollowerInTheLastMonth => LastFollowerInTheLastMonth::class,
            self::LastFollowerInTheLastWeek => LastFollowerInTheLastWeek::class,
            self::MostIdleEmployee => MostIdleEmployee::class,
            self::Random => Random::class,
        };
    }
}
