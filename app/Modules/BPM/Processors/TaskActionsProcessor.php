<?php

namespace Modules\BPM\Processors;

use App\Core\NotificationTemplate\Entities\NotificationTemplate;
use Core\User\Entities\User;
use Modules\BPM\Entities\Task;
use Modules\BPM\Enums\WorkflowStateActionType;
use Modules\BPM\Notifications\BPMEmailNotification;
use Modules\BPM\Notifications\BPMSmsNotification;

class TaskActionsProcessor
{
    public function __construct(private Task $task)
    {
    }

    public function sendSms(array $action)
    {
        $user = $this->findUser($action['send-to']);
        $notificationTemplate = NotificationTemplate::find($action['template']);
        $notification = new BPMSmsNotification($user, $notificationTemplate);

        $job = new (WorkflowStateActionType::from($action['action'])->jobClass())($user, $notification);

        $job::dispatch();
    }

    public function sendEmail(array $action)
    {
        $user = $this->findUser($action['send-to']);
        $notificationTemplate = NotificationTemplate::find($action['template']);
        $notification = new BPMEmailNotification($user, $notificationTemplate);

        $job = new (WorkflowStateActionType::from($action['action'])->jobClass())($user, $notification);

        $job::dispatch();
    }

    public function moveToTheNextStep(array $action)
    {
        $this->task->workflow_state_id = $this->task->nextWorkflowState()->id;
        $this->task->save();
    }

    public function moveToThePreviousStep(array $action)
    {
        $this->task->workflow_state_id = $this->task->preWorkflowState()->id;
        $this->task->save();
    }

    public function closeTheTask(array $action)
    {
        $this->task->close();
        $this->task->save();
    }

    private function findUser(string $sendTo)
    {
        if ($sendTo == 'owner') {
            return User::find($this->task->owner);
        } else {
            return User::find($this->task->creator);
        }
    }
}
