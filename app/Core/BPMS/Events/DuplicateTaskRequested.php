<?php

namespace App\Core\BPMS\Events;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\General\Contracts\Events\BroadcastEvent;
use App\Core\General\Enums\EventType;

class DuplicateTaskRequested implements BroadcastEvent
{
    public function __construct(
        public readonly Task $duplicatedTask,
        public readonly TaskDTO $taskData,
        public readonly string $description
    ) {
    }

    public static function entityVarName(): string
    {
        return 'task';
    }

    public function eventType(): EventType
    {
        return EventType::RETRY;
    }

    public function broadcastData(): array
    {
        return [
            'task' => $this->duplicatedTask,
            'taskData' => $this->taskData,
        ];
    }
}
