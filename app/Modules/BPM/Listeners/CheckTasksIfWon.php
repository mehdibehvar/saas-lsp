<?php

namespace App\Modules\BPM\Listeners;

use App\Modules\LMS\Entities\Enrollment\Enrollment;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Modules\BPM\Entities\Workflow\Workflow;
use App\Modules\BPM\Enums\WorkflowStatePositionStatusType;

class CheckTasksIfWon implements ShouldQueue
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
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
        # find enrollments with tasks that is not won!
        $enrollments = Enrollment::join('bpm_tasks', function ($join) {
            $join->on('enrollments.product_id', '=', 'bpm_tasks.product_id')->on('enrollments.user_id', '=', 'bpm_tasks.user_id');
        })
            ->where('bpm_tasks.workflow_id', $saleWorkflow->id)
            ->where('bpm_tasks.workflow_final_status', '!=', WorkflowStatePositionStatusType::FINAL_SUCCESS->value)
            ->whereNull('enrollments.refunded_at')
            ->select('enrollments.*')
            ->get();

        # prevent bulk sms if bug occurs ...
        if (count($enrollments) > 100)
            return;

        // if it is successfully done, do not send any sms
        foreach ($enrollments as $enrollment)
            MarkTaskAsWonForEnrollment::execute($enrollment);
    }
}
