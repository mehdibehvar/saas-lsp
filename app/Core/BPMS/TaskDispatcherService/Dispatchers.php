<?php

namespace App\Core\BPMS\TaskDispatcherService;

use App\Core\BPMS\TaskDispatcherService\Dispatchers\LastFollowupOwner;
use App\Core\BPMS\TaskDispatcherService\Dispatchers\MostIdleEmployeeCurrentMonth;
use App\Core\BPMS\TaskDispatcherService\Dispatchers\MostIdleEmployeeCurrentWeek;
use App\Core\BPMS\TaskDispatcherService\Dispatchers\MostIdleEmployeeToday;
use App\Core\BPMS\TaskDispatcherService\Dispatchers\MostIdleEmployeeTomorrow;
use App\Core\BPMS\TaskDispatcherService\Dispatchers\Random;

enum Dispatchers: string
{
    case LastFollowupOwner = 'last_followup_owner';
    case MostIdleEmployeeToday = 'most_idle_employee_today';
    case MostIdleEmployeeTomorrow = 'most_idle_employee_tomorrow';
    case MostIdleEmployeeCurrentWeek = 'most_idle_employee_week';
    case MostIdleEmployeeCurrentMonth = 'most_idle_employee_month';
    case Random = 'random';

    public function isDefault()
    {
        return $this == self::MostIdleEmployeeTomorrow;
    }

    public function toPersian()
    {
        return match ($this) {
            self::Random => 'رندوم',
            self::LastFollowupOwner => 'انتساب به آخرین مسئول پیگیری کننده',
            self::MostIdleEmployeeToday => 'خلوت ترین فرد در امروز',
            self::MostIdleEmployeeTomorrow => 'خلوت ترین فرد تا فردا',
            self::MostIdleEmployeeCurrentWeek => 'خلوت ترین فرد در هفته',
            self::MostIdleEmployeeCurrentMonth => 'خلوت ترین فرد در ماه',
        };
    }

    public function toClass()
    {
        return match ($this) {
            self::Random => Random::class,
            self::LastFollowupOwner => LastFollowupOwner::class,
            self::MostIdleEmployeeToday => MostIdleEmployeeToday::class,
            self::MostIdleEmployeeTomorrow => MostIdleEmployeeTomorrow::class,
            self::MostIdleEmployeeCurrentWeek => MostIdleEmployeeCurrentWeek::class,
            self::MostIdleEmployeeCurrentMonth => MostIdleEmployeeCurrentMonth::class,
        };
    }
}
