<?php

namespace App\Core\BPMS\Commands;

use App\Core\BPMS\Services\FixCallConflict\FixCallConflict;
use Illuminate\Console\Command;

class FixCallConflictTasksCommand extends Command
{
    protected $signature = 'task:fix-call-conflict';

    protected $description = "Synchronizing the owners of a user's tasks";

    public function __construct(
        private readonly FixCallConflict $fixCallConflict,
    ) {
        parent::__construct();
    }

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');

        $updatedTasksCount = $this->fixCallConflict
            ->inCliMode()
            ->fix();

        $this->info(' ');
        $this->info("{$updatedTasksCount} Tasks was updated");
    }
}
