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

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\DistributionTask\Contracts\BaseOwnerSelector;
use App\Core\BPMS\Services\DistributionTask\Contracts\OwnerSelectorStrategy;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Criteria\JustOwnerCandidates;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Criteria\WithLeadTasksCount;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;

class LeastLead extends BaseOwnerSelector implements OwnerSelectorStrategy
{
    public function __construct(
        private readonly UserRepository $ownerRepository
    ) {
    }

    public function select(Task $task, array $ownerCandidates = []): ?User
    {
        $availableOwners = $this->getAvailableOwners($task, $ownerCandidates);
        $owners          = $this->ownerRepository
            ->newQuery()
            ->pushCriteria(new JustOwnerCandidates($availableOwners))
            ->pushCriteria(new WithLeadTasksCount())
            ->get(['id', 'display_name'])
        ;

        return $owners
            ->sortBy('lead_tasks_count')
            ->first()
        ;
    }
}
