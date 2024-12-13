<?php

namespace App\Services\Stats;

use App\Core\User\Services\Stats\UserStatService;
use App\Modules\LMS\Enrollment\Services\Stat\LMSStatService;

class StatsLoader
{
    public static function all(): array
    {
       return [
           UserStatService::class,
           LMSStatService::class,
       ];
    }
}
