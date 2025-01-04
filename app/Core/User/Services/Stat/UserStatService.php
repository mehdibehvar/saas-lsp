<?php

namespace App\Core\User\Services\Stat;

use App\Collections\StatsCollection;
use App\Contracts\StatsModuleInterface;
use App\Core\User\Repositories\UserRepository;
use App\ValueObjects\Stat;

class UserStatService implements StatsModuleInterface
{
    public function __construct(public UserRepository $userRepository)
    {
    }
    public function getStats(): StatsCollection
    {
        $statsCollection = StatsCollection::getInstance();

        $statsCollection->add(new Stat(
            "total_users",
            $this->userRepository
            ->where("is_blocked", false)
            ->count()
        ));

        return $statsCollection;
    }
}
