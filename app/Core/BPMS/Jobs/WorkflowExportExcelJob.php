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

namespace App\Core\BPMS\Jobs;

use App\Core\BPMS\Criteria\ManualBulkActionTaskCriteria;
use App\Core\BPMS\DTOs\ManualBulkActionDTO;
use App\Core\BPMS\Entities\ManualBulkAction;
use App\Core\BPMS\Excel\WorkflowExportExcel;
use App\Core\BPMS\Repositories\TaskRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class WorkflowExportExcelJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private readonly ManualBulkAction $manualBulkAction
    ) {
    }

    public function handle(): void
    {
        $filters = $this->manualBulkAction->filters;
        $query = resolve(TaskRepository::class)
            ->pushCriteria(resolve(ManualBulkActionTaskCriteria::class, [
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
            ]));

        $data = [];
        $query->chunk(100, static function ($tasks) use (&$data): void {
            foreach ($tasks as $task) {
                $data[] = $task;
            }
        });

        (new WorkflowExportExcel())
            ->setColumns($this->manualBulkAction->filters['column'])
            ->setCollection($data)
            ->store($this->manualBulkAction->filePath, 'public');

        $disableDownloadHour = config('workflow.workflow_export_disable_download_hour');

        WorkflowExportExcelDeleteJob::dispatch($this->manualBulkAction)
            ->delay($this->manualBulkAction->created_at->addHours($disableDownloadHour));
    }
}
