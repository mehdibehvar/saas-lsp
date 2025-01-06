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

namespace App\Core\BPMS\Services\DistributionTask\OwnerSelector;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\DistributionTask\Contracts\OwnerSelectorStrategy;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\Selectors\Random;
use App\Core\User\Entities\User;
use Illuminate\Support\Facades\Log;

class OwnerSelector
{
    public function select(
        Task $task,
        array $ownerCandidates = [],
        ?OwnerSelectorMap $selector = null
    ): ?User {
        try {
            $owner = $this->getSelector($task, $selector)
                ->select($task, $ownerCandidates)
            ;

            if (null !== $owner) {
                return $owner;
            }

            return $this->getSelector($task, OwnerSelectorMap::Random)
                ->select($task, $ownerCandidates)
            ;
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return resolve(Random::class)
                ->select($task)
            ;
        }
    }

    private function getSelector(Task $task, ?OwnerSelectorMap $selector = null): OwnerSelectorStrategy
    {
        $selector ??= OwnerSelectorMap::from(
            $task->workflow->distribution_plan['owner_selector']
        );

        return resolve($selector->getSelectorClass());
    }
}
