<?php

namespace Modules\BPM\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\BPM\Entities\Task;
use Modules\BPM\Enums\WorkflowStateActionType;
use Modules\BPM\Processors\TaskActionsProcessor;

//implements ShouldQueue
class TaskExitsFromTheWorkflowState
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(private Task $task)
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $actions = $this->task->workflowState()->first()->actions;

        $taskActionsProcessors = new TaskActionsProcessor($this->task);
        foreach ($actions as $action) {
            $methodName = lcfirst(WorkflowStateActionType::from($action['action'])->name);
            $taskActionsProcessors->{$methodName}($action);
        }
    }
}
