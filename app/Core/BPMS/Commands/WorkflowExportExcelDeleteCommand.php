<?php

namespace App\Core\BPMS\Commands;

use App\Core\BPMS\Jobs\WorkflowExportExcelDeleteJob;
use App\Core\BPMS\Repositories\WorkflowExportRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class WorkflowExportExcelDeleteCommand extends Command
{
    protected $signature = 'workflow:excel_delete';

    protected $description = 'remove excel exported workflow task';

    private ProgressBar $progressBar;

    public function __construct(
        private WorkflowExportRepository $repository
    ) {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');

        $disableDownloadHour = config('workflow.workflow_export_disable_download_hour');
        $query = $this->repository->where('created_at', '>=', Carbon::now()->subHours($disableDownloadHour));

        $total = $query->count();
        $this->progressBar->start($total);

        $query->chunk(100, function ($workflowExports) {
            foreach ($workflowExports as $workflowExport) {
                WorkflowExportExcelDeleteJob::dispatch($workflowExport);

                $this->progressBar->advance();
            }
        });

        $this->info(' ');
        $this->progressBar->finish();
        $this->info('DONE!');
    }
}
