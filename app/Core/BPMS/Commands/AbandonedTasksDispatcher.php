<?php

namespace App\Core\BPMS\Commands;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\StatePosition;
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

    public function handle()
    {
        $this->info(' ');
        $this->info('Starting ...');

        $baseQuery = Task::query()
            ->where(function (Builder $query) {
                $query->whereNull('owner_id')
                    ->orWhereNull('next_followup_date');
            })
            ->whereHas('state', function (Builder $query) {
                $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
            });

        $total = $baseQuery->count();
        if ($total == 0) {
            $this->warn('There is no abandoned task.');
            return;
        }

        $this->progressBar->start($total);
        $baseQuery
            ->chunkById(15, function ($results, $page) {

                /** @var Task $task */
                foreach ($results as $task) {
                    $this->taskDispatcher->dispatch($task);
                    $this->progressBar->advance();
                }

            });

        $this->info(' ');
        $this->progressBar->finish();
        $this->info('DONE!');
    }
}
