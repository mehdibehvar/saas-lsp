<?php

namespace App\Core\BPMS\Events;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Contracts\Events\BroadcastEvent;
use App\Core\General\Enums\EventType;
use App\Core\User\Entities\User;

class ManuallyCreatedTask extends BaseBusinessEvent implements BroadcastEvent
{
    use TaskAvailableUsers;

    public function __construct(
        public Task $task,
        public User $user,
        public ?string $description = null,
        public FollowupType $followupType = FollowupType::Followup,
    ) {
    }

    public static function toPersian(): string
    {
        return 'ایجاد تسک CRM جدید';
    }

    public static function entityVarName(): string
    {
        return 'task';
    }

    public function eventType(): EventType
    {
        return EventType::CREATE;
    }

    public function broadcastData(): array
    {
        return [
            'task' => $this->task
        ];
    }
}
