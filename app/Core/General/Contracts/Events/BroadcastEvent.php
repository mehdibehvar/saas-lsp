<?php

namespace App\Core\General\Contracts\Events;

use App\Core\General\Enums\EventType;

interface BroadcastEvent
{
    public static function entityVarName(): string;

    public function eventType(): EventType;

    public function broadcastData(): array;
}
