<?php

namespace App\Core\BPMS\Events;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;

class TaskUpdated extends BaseBusinessEvent
{
    public function __construct(
        public Task $beforeUpdate,
        public Task $task,
        public User $user
    )
    {
    }

    public static function toPersian(): string
    {
        return 'بروزرسانی اطلاعات تسک CRM';
    }

    public static function entityVarName(): string
    {
        return 'task';
    }
}
