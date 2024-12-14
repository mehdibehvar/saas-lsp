<?php

namespace App\Modules\LMS\Enrollment\Services\Stat;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;

class LMSStatService implements StatsModuleInterface
{

    public function getStats(): StatsCollection
    {
        return new StatsCollection([
            "total_users" => 5000
        ]);
    }

    public function getModuleName(): string
    {
        return "LMS";
    }
}
