<?php

namespace App\Core\BPMS\Events;

use App\Core\BPMS\Entities\Task;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Contracts\Events\BroadcastEvent;
use App\Core\General\Enums\EventType;
use App\Core\User\Entities\User;

class TaskUpdated extends BaseBusinessEvent implements BroadcastEvent
{
    public function __construct(
        public Task $beforeUpdate,
        public Task $task,
        public User $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'بروزرسانی اطلاعات تسک CRM';
    }

    public static function entityVarName(): string
    {
        return 'task';
    }

    public function eventType(): EventType
    {
        return EventType::UPDATE;
    }

    public function broadcastData(): array
    {
        return [
            'task' => $this->task,
        ];
    }
}
