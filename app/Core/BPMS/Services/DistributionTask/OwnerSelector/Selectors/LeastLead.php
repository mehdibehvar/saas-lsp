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
use App\Core\BPMS\Services\DistributionTask\Contracts\OwnerSelectorStrategy;
use App\Core\BPMS\Services\DistributionTask\Exceptions\DispatchException;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Criteria\JustOwnerCandidates;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Criteria\WithLeadTasksCount;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerRepository;
use App\Core\User\Entities\User;

class LeastLead implements OwnerSelectorStrategy
{
    public function __construct(
        private readonly OwnerRepository $ownerRepository
    ) {
    }

    public function select(Task $task): User
    {
        $ownerCandidates = $task->workflow
            ->ownerCandidates
            ->pluck('id')
            ->toArray()
        ;
        $owners = $this->ownerRepository
            ->pushCriteria(resolve(JustOwnerCandidates::class, compact('ownerCandidates')))
            ->pushCriteria(resolve(WithLeadTasksCount::class))
            ->get(['id', 'display_name'])
        ;

        if ($owners->isEmpty()) {
            throw DispatchException::ownerNotFound();
        }

        return $owners
            ->sortBy('lead_tasks_count')
            ->first()
        ;
    }
}
