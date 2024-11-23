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

use App\Core\BPMS\DTOs\ManualBulkActionDTO;
use App\Core\BPMS\Entities\ManualBulkAction;
use App\Core\BPMS\Jobs\WorkflowExportExcelJob;

class ExportExcelAction implements ActionInterface
{
    public function handle(ManualBulkAction $manualBulkAction, ManualBulkActionDTO $dto): void
    {
        WorkflowExportExcelJob::dispatch($manualBulkAction, $dto);
    }
}
