<?php

namespace Modules\BPM\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\BPM\Entities\Action;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;

class UpdateTaskWhenActionCreated
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(private Action $action)
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $task = $this->action->task;
        $task->next_action_date = $this->action->next_action_date;
        $task->last_action_date = $this->action->created_at;
        # TOFIX: BusinessRule (change position_status based on next state?)
        if($task->workflow->is_sale)
            $task->changeStateTo($task->workflow->states()->where('position_status', WorkflowStatePositionStatusType::MIDDLE)->first());
        $task->save();
    }
}
