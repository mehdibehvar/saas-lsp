<?php

namespace App\Core\BPMS\Jobs;

use App\Core\BPMS\Entities\WorkflowExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class WorkflowExportExcelDeleteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly WorkflowExport $workflowExport)
    {
    }

    public function handle(): void
    {
        $disableDownloadHour = config('workflow.workflow_export_disable_download_hour');
        if (! $this->workflowExport->created_at->addHours($disableDownloadHour)->isPast()) {
            return;
        }

        Storage::disk('public')->delete($this->workflowExport->filePath);
    }
}
