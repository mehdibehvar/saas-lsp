<?php

namespace App\Core\BPMS\Shared\Listeners;

use App\Modules\BPM\DTOs\UserInfo;
use App\Modules\BPM\Listeners\AuthService;
use App\Modules\BPM\Listeners\SmsService;
use App\Modules\BPM\Listeners\Validation;
use BPM\Shared\Entities\Task;
use BPM\Shared\Entities\Workflow\Workflow;
use Enrollment;
use function App\Modules\BPM\Listeners\to_persian_price;

class MarkTaskAsWonForEnrollment
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(private Enrollment $enrollment)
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
        $saleWorkflow = Workflow::find(1);
        $userinfo = UserInfo::fromUser($this->enrollment->user_id);
        $task = Task::alreadyExists($this->enrollment->product_id, $userinfo, $saleWorkflow);

        if (!$task || $task->workflow_id != $saleWorkflow->id)
            return;

        $task->won($this->enrollment);

        if (count($task->actions) == 0)
            $task->owner_id = AuthService::system_id(); // system

        $task->save();

        if (!Validation::is_valid_mobile($task->owner->mobile) || $this->enrollment->current_paid < 100000)
            return;

        // TODO: send SMS To call_center
        SmsService::queueInstantly($task->owner->mobile, 'task-won', [
            $task->owner->firstname,
            $task->product->title_short . '-به-' . $task->full_name . "(" . to_persian_price($task->income, 1) . ")",
            "https://7Learn.com/task/$task->id"
        ]);
    }
}
