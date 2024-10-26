<?php

declare(strict_types=1);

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
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerRepository;
use App\Core\User\Entities\User;
use App\Criteria\InRandomOrder;

class Balance extends BaseOwnerSelector implements OwnerSelectorStrategy
{
    public function __construct(
        private readonly OwnerRepository $ownerRepository,
    ) {
    }

    public function select(Task $task, array $ownerCandidates = []): ?User
    {
        $state = BalanceState::getInstance();
        $availableOwners = $this->getAvailableOwners($task, $ownerCandidates);
        $ownerId = $state->getOwnerIdWithFewestTasks($availableOwners);
        if (null === $ownerId) {
            $owner = $this->randomOwner($availableOwners);
            $state->updateOwnerState($owner->id);

            return $owner;
        }

        $owner = $this->ownerRepository
            ->newQuery()
            ->pushCriteria(new JustOwnerCandidates($availableOwners))
            ->where('id', '=', $ownerId)
            ->first(['id', 'display_name'])
        ;
        $state->updateOwnerState($owner->id);

        return $owner;
    }

    private function randomOwner(array $availableOwners): ?User
    {
        return $this->ownerRepository
            ->newQuery()
            ->pushCriteria(new JustOwnerCandidates($availableOwners))
            ->pushCriteria(new InRandomOrder())
            ->first(['id', 'display_name'])
        ;
    }
}
