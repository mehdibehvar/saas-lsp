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

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Services\DistributionTask\Exceptions\DispatchException;
use App\Core\BPMS\Services\DistributionTask\TaskDispatcher;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class AbandonedTasksDispatcher extends Command
{
    protected $signature = 'task:dispatch-abandoned';

    protected $description = 'Redistribution of abandoned tasks';

    private ProgressBar $progressBar;

    public function __construct(
        private TaskDispatcher $taskDispatcher
    ) {
        parent::__construct();

        $this->progressBar = new ProgressBar(new ConsoleOutput());
    }

    public function handle(): void
    {
        $this->info(' ');
        $this->info('Starting ...');

        $baseQuery = Task::query()
            ->where(static function (Builder $query): void {
                $query->whereNull('owner_id')
                    ->orWhereNull('next_followup_date')
                ;
            })
            ->where('pinned', '=', false)
            ->whereHas('state', static function (Builder $query): void {
                $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
            })
        ;

        $total = $baseQuery->count();
        if (0 === $total) {
            $this->warn('There is no abandoned task.');

            return;
        }

        $this->progressBar->start($total);
        $baseQuery
            ->chunkById(15, function ($results, $page): void {
                /** @var Task $task */
                foreach ($results as $task) {
                    try {
                        $this->taskDispatcher->dispatch($task);
                    } catch (DispatchException $exception) {
                        $this->warn($exception->getMessage());
                    }
                    $this->progressBar->advance();
                }
            })
        ;

        $this->info(' ');
        $this->progressBar->finish();
        $this->info('DONE!');
    }
}
