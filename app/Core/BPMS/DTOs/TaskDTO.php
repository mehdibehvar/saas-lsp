<?php

namespace App\Core\BPMS\DTOs;

use App\Core\BPMS\Enums\TaskPriority;
use Illuminate\Support\Carbon;

class TaskDTO
{
    public function __construct(
        public readonly string        $fullName,
        public readonly string        $mobile,
        public readonly ?string       $email = null,
        public readonly ?int          $userId = null,
        public readonly ?string       $entityType = null,
        public readonly ?int          $entityId = null,
        public readonly ?array        $variableValues = null,
        public readonly ?string       $description = null,
        public readonly ?array        $payload = [],
        public readonly ?int          $state = null,
        public readonly ?int          $owner = null,
        public readonly ?Carbon       $nextFollowupDate = null,
        public readonly ?TaskPriority $priority = null,
    )
    {
    }
}
