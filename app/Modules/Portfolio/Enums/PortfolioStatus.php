<?php

namespace App\Modules\Portfolio\Enums;

enum PortfolioStatus: int
{
    case NotStartedYet = 1;
    case InProgress = 2;
    case Completed= 3;
    case Cancelled = 4;

}
