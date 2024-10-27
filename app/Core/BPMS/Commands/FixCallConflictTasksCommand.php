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

use App\Core\BPMS\Services\OwnerConflictResolution\Exceptions\CallConflictException;
use App\Core\BPMS\Services\OwnerConflictResolution\FixCallConflict;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

class FixCallConflictTasksCommand extends Command
{
    protected $signature = 'task:fix-call-conflict';

    protected $description = "Synchronizing the owners of a user's tasks";

    public function __construct(
        private readonly FixCallConflict $fixCallConflict,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info(' ');
        $this->info('Starting ...');

        try {
            $updatedTasksCount = $this->fixCallConflict
                ->inCliMode()
                ->fix()
            ;
        } catch (CallConflictException $exception) {
            Log::error($exception->getMessage(), compact('exception'));
            $this->error('Command failed!');

            return SymfonyCommand::FAILURE;
        }

        $this->info(' ');
        $this->info("{$updatedTasksCount} Tasks was updated");

        return SymfonyCommand::SUCCESS;
    }
}
