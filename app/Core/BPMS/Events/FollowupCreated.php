<?php

namespace App\Core\BPMS\Events;

use App\Core\BPMS\Entities\Followup;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\General\Contracts\Events\BroadcastEvent;
use App\Core\General\Enums\EventType;

class FollowupCreated extends BaseBusinessEvent implements BroadcastEvent
{
    public function __construct(public Followup $followup)
    {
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
}
