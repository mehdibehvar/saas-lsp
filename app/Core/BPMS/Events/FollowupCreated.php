<?php

namespace App\Core\BPMS\Events;

use App\Core\BPMS\Entities\Followup;
use App\Core\General\Contracts\Events\TargetUsers as AvailableUsersContract;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Contracts\Events\BroadcastEvent;
use App\Core\General\Enums\EventType;
use App\Core\General\Services\BusinessEvent\TargetUserItem;

class FollowupCreated extends BaseBusinessEvent implements BroadcastEvent
{
    use TaskAvailableUsers {
        TaskAvailableUsers::targetUsers as taskAvailableUsers;
    }

    public function __construct(
        public Followup $followup,
        public Task     $task,
        public User     $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'ایجاد پیگیری جدید';
    }

    public static function entityVarName(): string
    {
        return 'followup';
    }

    public function eventType(): EventType
    {
        return EventType::CREATE;
    }

    public function broadcastData(): array
    {
        return [
            'followup' => $this->followup,
        ];
    }

    public static function targetUsers(): AvailableUsersContract
    {
        return static::taskAvailableUsers()
            ->addTargetUserItem(
                'bpms_followups.created_by',
                new TargetUserItem(
                    'ایجاد کننده پیگیری',
                    static function (self $event) {
                        return $event->followup->creator;
                    }
                ),
            )
        ;
    }
}
