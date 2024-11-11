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

namespace App\Core\BPMS\Jobs;

use App\Core\BPMS\Entities\ManualBulkAction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class WorkflowExportExcelDeleteJob implements ShouldQueue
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
        $disableDownloadHour = config('workflow.workflow_export_disable_download_hour');
        if (!$this->manualBulkAction->created_at->addHours($disableDownloadHour)->isPast()) {
            return;
        }

        Storage::disk('public')->delete($this->manualBulkAction->filePath);
    }
}
