<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\DistributionTask\Contracts\BaseOwnerSelector;
use App\Core\BPMS\Services\DistributionTask\Contracts\OwnerSelectorStrategy;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\MostIdleOwnerFinder;
use App\Core\User\Entities\User;

class MostIdle extends BaseOwnerSelector implements OwnerSelectorStrategy
{
    public function __construct(
        private readonly MostIdleOwnerFinder $ownerFinder
    ) {
    }

    public function select(Task $task): ?User
    {
        $availableOwnerIds = $this->getAvailableOwners($task);

        return $this->ownerFinder->find(
            DateRange::today(),
            $availableOwnerIds
        );
    }
}
