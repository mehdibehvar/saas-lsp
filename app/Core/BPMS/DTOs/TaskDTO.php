<?php

namespace App\Core\BPMS\DTOs;

use App\Core\BPMS\Enums\TaskPriority;
use Illuminate\Support\Carbon;

class TaskDTO
{
    public function __construct(
        public readonly string        $fullName,
        public readonly string        $mobile,
        public readonly ?string       $email,
        public readonly ?string       $entityType,
        public readonly ?int          $entityId,
        public readonly ?array        $variableValues,
        public readonly ?int          $state,
        public readonly ?int          $owner,
        public readonly ?Carbon       $nextFollowupDate,
        public readonly ?TaskPriority $priority,
        public readonly ?string       $description,
    )
    {
    }
}
