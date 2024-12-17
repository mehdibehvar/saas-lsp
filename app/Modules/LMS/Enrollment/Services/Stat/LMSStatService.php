<?php

namespace App\Modules\LMS\Enrollment\Services\Stat;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\ValueObjects\Stat;

class LMSStatService implements StatsModuleInterface
{
    public function getStats(): StatsCollection
    {
        $statsCollection = StatsCollection::getInstance();

        $statsCollection->add(new Stat("total_user", 5000));

        return $statsCollection;
    }

}
