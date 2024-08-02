<?php

namespace App\Core\BPMS\Events;

use App\Core\BPMS\Services\TaskImporter\TaskImporterState;

class TasksImported
{
    public function __construct(
        public readonly TaskImporterState $importerState
    ) {
    }
}
