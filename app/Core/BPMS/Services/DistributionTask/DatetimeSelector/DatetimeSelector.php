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

namespace App\Core\BPMS\Services\DistributionTask\DatetimeSelector;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\DistributionTask\Contracts\DatetimeSelectorStrategy;
use App\Core\User\Entities\User;
use Carbon\Carbon;

class DatetimeSelector
{
    public function select(
        Task $task,
        User $owner,
        ?DatetimeSelectorMap $selector = null,
    ): Carbon {
        return $this->getSelector($task, $selector)
            ->select($task, $owner)
        ;
    }

    private function getSelector(Task $task, ?DatetimeSelectorMap $selector = null): DatetimeSelectorStrategy
    {
        $selector ??= DatetimeSelectorMap::from(
            $task->workflow->distribution_plan['datetime_selector']
        );

        return resolve($selector->getSelectorClass());
    }
}
