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

use App\Core\BPMS\Services\OwnerConflictResolution\FixCallConflict;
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

    public function handle(): void
    {
        $this->info(' ');
        $this->info('Starting ...');

        $updatedTasksCount = $this->fixCallConflict
            ->inCliMode()
            ->fix()
        ;

        $this->info(' ');
        $this->info("{$updatedTasksCount} Tasks was updated");
    }
}
