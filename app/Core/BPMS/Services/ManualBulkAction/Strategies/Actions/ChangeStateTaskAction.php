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

namespace App\Core\BPMS\Services\ManualBulkAction\Strategies\Actions;

use App\Core\BPMS\Criteria\ManualBulkActionTaskCriteria;
use App\Core\BPMS\DTOs\ManualBulkActionDTO;
use App\Core\BPMS\Entities\ManualBulkAction;
use App\Core\BPMS\Repositories\TaskRepository;

class ChangeStateTaskAction implements ActionInterface
{
    public function __construct(
        private TaskRepository $taskRepository
    ) {
    }

    public function handle(ManualBulkAction $manualBulkAction): void
    {
        $filters = $manualBulkAction->filters;
        $this->taskRepository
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
            ->updateAll([
                'state_id' => $manualBulkAction->filters['new_state_id'],
            ])
        ;
    }
}
