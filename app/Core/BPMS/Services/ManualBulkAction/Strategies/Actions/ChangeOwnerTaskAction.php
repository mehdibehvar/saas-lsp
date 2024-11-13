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

namespace App\Core\BPMS\Services\ManualBulkAction\Strategies\Actions;

use App\Core\BPMS\Criteria\ManualBulkActionTaskCriteria;
use App\Core\BPMS\DTOs\ManualBulkActionDTO;
use App\Core\BPMS\Entities\ManualBulkAction;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher\BulkDispatchDTO;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher\ManualDispatcher;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use Illuminate\Support\Facades\Auth;

class ChangeOwnerTaskAction implements ActionInterface
{
    public function __construct(private TaskRepository $taskRepository)
    {
    }

    public function handle(ManualBulkAction $manualBulkAction): void
    {
        $filters = $manualBulkAction->filters;

        $taskIds = $this->getTasks($filters);

        $this->dispatchTasks($manualBulkAction, $taskIds, $filters['new_owners_id']);
    }

    private function getTasks(array $filters): array
    {
        $tasks = $this->taskRepository
            ->pushCriteria(resolve(
                ManualBulkActionTaskCriteria::class,
                [
                    'dto' => new ManualBulkActionDTO(
                        workflowId: (int) $filters['workflow_id'],
                        statesId: $filters['states_id'],
                        column: $filters['column'] ?? [],
                        entitiesType: $filters['entities_type'],
                        entitiesId: $filters['entities_id'],
                        ownersId: $filters['owners_id'] ?? [],
                        followupStartDate: $filters['followup_start_date'],
                        followupEndDate: $filters['followup_end_date'],
                    ),
                ]
            ))
            ->get(['id']);

        return $tasks->pluck('id')->toArray();
    }

    private function dispatchTasks(ManualBulkAction $manualBulkAction, array $taskIds, array $newOwnersId): void
    {
        resolve(ManualDispatcher::class)->bulkDispatch(
            new BulkDispatchDTO(
                $manualBulkAction->workflow,
                $taskIds,
                $newOwnersId,
                Auth::user(),
                OwnerSelectorMap::Balance,
                DatetimeSelectorMap::InTheMoment,
                true,
                true
            )
        );
    }
}
