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
use App\Core\BPMS\DTOs\BulkDispatchDTO;
use App\Core\BPMS\DTOs\ManualBulkActionDTO;
use App\Core\BPMS\Entities\ManualBulkAction;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use Illuminate\Support\Facades\Auth;

class ChangeOwnerTaskAction implements ActionInterface
{
    public function __construct(private TaskRepository $taskRepository)
    {
    }

    public function handle(ManualBulkAction $manualBulkAction, ManualBulkActionDTO $dto): void
    {
        $taskIds = $this->getTasks($dto);

        $this->dispatchTasks($manualBulkAction, $taskIds);
    }

    private function getTasks(ManualBulkActionDTO $dto): array
    {
        $tasks = $this->taskRepository
            ->pushCriteria(resolve(ManualBulkActionTaskCriteria::class, compact('dto')))
            ->get();

        return $tasks->pluck('id')->toArray();
    }

    private function dispatchTasks(ManualBulkAction $manualBulkAction, array $taskIds): void
    {
        $newOwnersId = $manualBulkAction->filters['new_owners_id'];
        resolve(ManualDispatcher::class)->bulkDispatch(
            new BulkDispatchDTO(
                workflow: $manualBulkAction->workflow,
                taskIds: $taskIds,
                owners: $newOwnersId,
                dispatcher: Auth::user(),
                ownerSelector: OwnerSelectorMap::Balance,
                datetimeSelector: DatetimeSelectorMap::InTheMoment,
                pinned: true,
                dispatchAll: true,
                ignoreFixCallConflict: true
            )
        );
    }
}
