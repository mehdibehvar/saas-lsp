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
use Illuminate\Support\Carbon;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class BacklogTasksDispatcher extends Command
{
    protected $signature = 'task:dispatch-backlogs';

    protected $description = 'Redistribution of backlog tasks';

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
            ->has('workflow')
            ->whereHas('state', static function (Builder $query): void {
                $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
            })
            ->whereNotNull('owner_id')
            ->whereNotNull('next_followup_date')
            ->where('pinned', '=', false)
            ->where('next_followup_date', '<', now())
        ;

        $total = $baseQuery->count();
        if (0 === $total) {
            $this->warn('There is no backlog task.');

            return;
        }

        $this->progressBar->start($total);
        $baseQuery
            ->with(['workflow:id,distribution_plan'])
            ->chunkById(
                20,
                function ($results): void {
                    foreach ($results as $task) {
                        /** @var Task $task */
                        $distributionPlan = $task->workflow->distribution_plan;
                        if (!$this->isRedistributionRequired(
                            (int) ($distributionPlan['redistribution_per_hour'] ?? 0),
                            $task->next_followup_date
                        )) {
                            continue;
                        }
                        try {
                            $this->taskDispatcher->dispatch($task);
                        } catch (DispatchException $exception) {
                            $this->warn($exception->getMessage());
                        }
                        $this->progressBar->advance();
                    }
                },
            )
        ;

        $this->info(' ');
        $this->progressBar->finish();
        $this->info('DONE!');
    }

    private function isRedistributionRequired(int $lagHours, Carbon $nextFollowupDate): bool
    {
        if ($lagHours <= 0) {
            return false;
        }

        return $nextFollowupDate->addHours($lagHours)->isPast();
    }
}
