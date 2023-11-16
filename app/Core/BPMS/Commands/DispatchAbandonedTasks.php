<?php

namespace App\Core\BPMS\Commands;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Services\TaskDispatcher\AutomaticTaskDispatcher;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class DispatchAbandonedTasks extends Command
{
    protected $signature = 'task:dispatch-abandoned';

    protected $description = 'Redistribution of abandoned tasks';

    private ProgressBar $progressBar;

    public function __construct()
    {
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
            $this->info('There is no abandoned task.');
            return;
        }

        $tab = '          ';
        $this->progressBar->start($total);
        $this->info(' ');
        $this->warn("task_id $tab owner_id $tab next_followup_date");
        $baseQuery
            ->chunkById(15, function ($results, $page) use ($tab) {

                /* @var Task $task */
                foreach ($results as $task) {
                    AutomaticTaskDispatcher::dispatch($task);

                    $task = $task->fresh();
                    $this->info("$task->id $tab $task->owner_id $tab $task->next_followup_date");

                    $this->progressBar->advance();
                    $this->info(' ');
                }

            });


        $this->info(' ');
        $this->progressBar->finish();
        $this->info('DONE!');
    }
}
