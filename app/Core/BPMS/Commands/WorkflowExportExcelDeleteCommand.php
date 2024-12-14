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

namespace App\Core\BPMS\Commands;

use App\Core\BPMS\Jobs\WorkflowExportExcelDeleteJob;
use App\Core\BPMS\Repositories\ManualBulkActionRepository;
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
        private ManualBulkActionRepository $repository
    ) {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle(): void
    {
        $this->info(' ');
        $this->info('Starting ...');

        $disableDownloadHour = config('workflow.workflow_export_disable_download_hour');
        $query               = $this->repository->where('created_at', '<', Carbon::now()->subHours($disableDownloadHour));

        $total = $query->count();
        $this->progressBar->start($total);

        $query->chunkById(100, function ($workflowExports): void {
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
