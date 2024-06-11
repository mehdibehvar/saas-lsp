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

namespace App\Core\BPMS\Services\TaskDispatcher\Dispatchers;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\TaskDispatcher\Contracts\Dispatcher;

class CustomDispatcher extends Dispatcher
{
    public function __construct(
        protected Task $task,
        protected array $distributionPlan,
        protected DateRange $dateRange,
        protected array $availableOwnerIds,
    ) {
        parent::__construct($task, $distributionPlan);
    }

    public function dispatch(): bool
    {
        $mostIdleEmployee = $this->findMostIdleFollower($this->dateRange, $this->availableOwnerIds);
        if (!$mostIdleEmployee) {
            return false;
        }

        return $this->referToFollower(
            $mostIdleEmployee,
            $this->diagnosisOfTheNextFollowUpDate($this->dateRange, $mostIdleEmployee->id)
        );
    }
}
