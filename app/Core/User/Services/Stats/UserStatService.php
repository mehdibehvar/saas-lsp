<?php

namespace App\Core\User\Services\Stats;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\ValueObjects\Stat;

class UserStatService implements StatsModuleInterface
{
    public function getStats(): StatsCollection
    {
        $statsCollection = StatsCollection::getInstance();

        $statsCollection->add(new Stat("total_users", 5000));
        $statsCollection->add(new Stat("total_register", 5000));

        return $statsCollection;
    }
}
