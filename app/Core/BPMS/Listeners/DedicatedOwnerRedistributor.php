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

namespace App\Core\BPMS\Listeners;

use App\Core\BPMS\Criteria\TaskBelongsToEntityCriteria;
use App\Core\BPMS\Criteria\TaskBelongsToWorkflowCriteria;
use App\Core\BPMS\Criteria\TaskNotFinalCriteria;
use App\Core\BPMS\Criteria\TaskNotPinnedCriteria;
use App\Core\BPMS\Events\DedicatedOwnerAssigned;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher\ManualDispatchDTO;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher\ManualDispatcher;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DedicatedOwnerRedistributor implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private readonly TaskRepository $taskRepository,
        private readonly ManualDispatcher $manualDispatcher,
    ) {
    }

    public function handle(DedicatedOwnerAssigned $event): void
    {
        $this->taskRepository
            ->newQuery()
            ->pushCriteria(new TaskBelongsToWorkflowCriteria($event->workflowId))
            ->pushCriteria(new TaskBelongsToEntityCriteria($event->entity))
            ->pushCriteria(new TaskNotFinalCriteria())
            ->pushCriteria(new TaskNotPinnedCriteria())
            ->chunkById(
                20,
                function ($tasks) use ($event): void {
                    foreach ($tasks as $task) {
                        $this->manualDispatcher->dispatch(
                            new ManualDispatchDTO(
                                task            : $task,
                                owners          : $event->ownerIds,
                                dispatcher      : $event->actor,
                                ownerSelector   : OwnerSelectorMap::Random,
                                datetimeSelector: DatetimeSelectorMap::MostIdle
                            )
                        );
                    }
                }
            )
        ;
    }
}
