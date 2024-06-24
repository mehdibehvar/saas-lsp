<?php

namespace App\Core\BPMS\Events;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;

class DuplicateTaskRequested
{
    public function __construct(
        public readonly Task $duplicatedTask,
        public readonly TaskDTO $taskData,
        public readonly string $applicantName
    ) {
    }
}
