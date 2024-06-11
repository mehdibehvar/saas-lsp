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

namespace App\Core\BPMS\Services\TaskDispatcher;

use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\TaskDispatcher\Contracts\Dispatcher;
use App\Core\BPMS\Services\TaskDispatcher\Dispatchers\CustomDispatcher;
use App\Core\BPMS\Services\TaskDispatcher\Dispatchers\RandomDispatcher;
use Illuminate\Foundation\Bus\Dispatchable;

class AutomaticTaskDispatcher
{
    use Dispatchable;

    public function __construct(
        protected Task $task,
        protected ?DateRange $dateRange = null,
        protected ?array $availableOwnerIds = null,
    ) {
    }

    public function handle(): void
    {
        $workflow = $this->task->workflow;
        if (!$workflow->hasDistributionPlan()) {
            return;
        }

        if (null !== $this->dateRange && null !== $this->availableOwnerIds) {
            $dispatched = (new CustomDispatcher(
                $this->task,
                $workflow->distribution_plan,
                $this->dateRange,
                $this->availableOwnerIds
            ))->dispatch();
            if ($dispatched) {
                return;
            }
        }

        $dispatched = $this->getDispatcher($workflow->distribution_plan, 'algorithm_1')?->dispatch();
        if ($dispatched) {
            return;
        }

        $dispatched = $this->getDispatcher($workflow->distribution_plan, 'algorithm_2')?->dispatch();
        if ($dispatched) {
            return;
        }

        // if task doesn't dispatched used random dispatcher.
        (new RandomDispatcher($this->task, $workflow->distribution_plan))->dispatch();
    }

    private function getDispatcher(array $distributionPlan, $algorithm): ?Dispatcher
    {
        $dispatcherKey = $distributionPlan[$algorithm] ?? null;
        if (!$dispatcherKey) {
            return null;
        }

        $dispatcher      = Dispatchers::from($dispatcherKey);
        $dispatcherClass = $dispatcher->getClass();

        return new $dispatcherClass($this->task, $distributionPlan);
    }
}
