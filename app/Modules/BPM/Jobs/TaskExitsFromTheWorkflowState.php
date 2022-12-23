<?php

namespace Modules\BPM\Jobs;

use App\Core\NotificationTemplate\Entities\NotificationTemplate;
use Core\User\Entities\User;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\BPM\Entities\Task;
use Modules\BPM\Enums\WorkflowStateActionType;
use Modules\BPM\Processors\TaskActionsProcessors;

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

        $taskActionsProcessors = new TaskActionsProcessors($this->task);
        foreach ($actions as $action) {
            $taskActionsProcessors->{lcfirst(WorkflowStateActionType::from($action['action'])->name)}($action);
        }
    }
}
