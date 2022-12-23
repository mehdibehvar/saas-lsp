<?php

namespace Modules\BPM\Processors;

use App\Core\NotificationTemplate\Entities\NotificationTemplate;
use Core\User\Entities\User;
use Modules\BPM\Entities\Task;
use Modules\BPM\Enums\WorkflowStateActionType;

class TaskActionsProcessors
{
    public function __construct(private Task $task)
    {
    }

    public function sendSms(array $action)
    {
        $user = $this->findUser($action['send-to']);
        $notificationTemplate = NotificationTemplate::find($action['template']);

        $job = new (WorkflowStateActionType::from($action['action'])->jobClass())($user, $notificationTemplate);

        $job::dispatch();
    }

    public function sendEmail()
    {

    }

    public function moveToTheNextStep()
    {

    }

    public function moveToThePreviousStep()
    {

    }

    public function closeTheTask()
    {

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
