<?php

namespace App\Core\BPMS\Events;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;

class ChangedTaskWorkflowState extends BaseBusinessEvent
{
    use TaskAvailableUsers;

    public function __construct(
        public Task $task,
        public Workflow $workflow,
        public WorkflowState $state,
        public ?User $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'تغییر مرحله فرایند تسک CRM';
    }

    public static function entityVarName(): string
    {
        return 'task';
    }
}
