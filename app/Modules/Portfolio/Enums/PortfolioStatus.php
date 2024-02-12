<?php

namespace App\Modules\Portfolio\Enums;

enum PortfolioStatus: int
{
    case NotStartedYet = 1;
    case InProgress = 2;
    case Completed= 3;
    case Cancelled = 4;

    public function toPersian(): string
    {
        return match ($this){
            self::NotStartedYet => 'شروع نشده',
            self::InProgress => 'در حال انجام',
            self::Completed => 'تکمیل شده',
            self::Cancelled => 'لغو شده',
        };
    }
}
