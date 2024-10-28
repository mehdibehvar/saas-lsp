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

namespace App\Core\BPMS\Services\DistributionTask\Contracts;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Utilities\DedicatedOwner;

abstract class BaseOwnerSelector
{
    protected function getAvailableOwners(Task $task, array $ownerCandidates = []): array
    {
        $dedicatedOwners = DedicatedOwner::find($task->workflow, $task->entity);

        if (!empty($dedicatedOwners)) {
            return $dedicatedOwners;
        }

        if (!empty($ownerCandidates)) {
            return $ownerCandidates;
        }

        return $task->workflow
            ->ownerCandidates
            ->pluck('id')
            ->toArray()
        ;
    }
}
