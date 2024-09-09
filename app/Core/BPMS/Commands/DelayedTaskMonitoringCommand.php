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

use App\Core\BPMS\Services\DelayedTaskMonitoring\DelayedTaskMonitor;
use Illuminate\Console\Command;

class DelayedTaskMonitoringCommand extends Command
{
    protected $signature = 'task:delayed-monitoring';

    protected $description = 'Monitoring delayed task';

    public function __construct(
        private readonly DelayedTaskMonitor $delayedTaskMonitor,
    ) {
        parent::__construct();
    }

    public function handle(): void
    {
        $this->info(' ');
        $this->info('Starting ...');

        $updatedTasksCount = $this->delayedTaskMonitor
            ->inCliMode()
            ->monitor()
        ;

        $this->info(' ');
        $this->info("{$updatedTasksCount} Tasks was updated");
    }
}
