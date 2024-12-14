<?php

namespace App\Core\User\Services\Stats;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;

class UserStatService implements StatsModuleInterface
{
    public function getStats(): StatsCollection
    {
        return new StatsCollection([
            "total_users" => 50,
            "total_register" => 50
        ]);
    }

    public function getModuleName(): string
    {
        return "User";
    }
}
