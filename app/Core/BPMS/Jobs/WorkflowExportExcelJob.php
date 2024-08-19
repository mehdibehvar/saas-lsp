<?php

namespace App\Core\BPMS\Jobs;

use App\Core\BPMS\Criteria\WorkflowExportedTaskCriteria;
use App\Core\BPMS\DTOs\WorkflowExportDTO;
use App\Core\BPMS\Entities\WorkflowExport;
use App\Core\BPMS\Excel\WorkflowExportExcel;
use App\Core\BPMS\Repositories\TaskRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class WorkflowExportExcelJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly WorkflowExport $workflowExport)
    {
    }

    public function handle(): void
    {
        $query = resolve(TaskRepository::class)
            ->pushCriteria(resolve(WorkflowExportedTaskCriteria::class, [
                'dto' => WorkflowExportDTO::fromArray($this->workflowExport->filters)
            ]));

        $data = [];
        $query->chunk(100, function ($tasks) use (&$data) {
            foreach ($tasks as $task) {
                $data[] = $task;
            }
        });

        (new WorkflowExportExcel())
            ->setColumns($this->workflowExport->filters['column'])
            ->setCollection($data)
            ->store($this->workflowExport->filePath, 'public');

        $disableDownloadHour = config('workflow.workflow_export_disable_download_hour');

        WorkflowExportExcelDeleteJob::dispatch($this->workflowExport)
            ->delay($this->workflowExport->created_at->addHours($disableDownloadHour));
    }
}
