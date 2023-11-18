<?php

namespace App\Core\BPMS\Services\TaskDispatcher;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Services\TaskDispatcher\Contracts\Dispatcher;
use App\Core\BPMS\Services\TaskDispatcher\Dispatchers\Random;
use Illuminate\Foundation\Bus\Dispatchable;

class AutomaticTaskDispatcher
{
    use Dispatchable;

    public function __construct(protected Task $task)
    {
    }

    public function handle(): void
    {
        $workflow = $this->task->workflow;
        if (!$workflow->hasDistributionPlan()) {
            return;
        }

        $dispatched = $this->getDispatcher($workflow->distribution_plan, 'algorithm_1')?->dispatch();
        if ($dispatched) {
            return;
        }

        $dispatched = $this->getDispatcher($workflow->distribution_plan, 'algorithm_2')?->dispatch();
        if ($dispatched) {
            return;
        }

        // if task doesn't dispatched used random dispatcher.
        (new Random($this->task, $workflow->distribution_plan))->dispatch();
    }

    private function getDispatcher(array $distributionPlan, $algorithm): ?Dispatcher
    {
        $dispatcherKey = $distributionPlan[$algorithm] ?? null;
        if (!$dispatcherKey) {
            return null;
        }

        $dispatcher = Dispatchers::from($dispatcherKey);
        $dispatcherClass = $dispatcher->getClass();

        return new $dispatcherClass($this->task, $distributionPlan);
    }
}
