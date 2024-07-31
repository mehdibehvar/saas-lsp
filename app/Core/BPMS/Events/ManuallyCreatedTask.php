<?php

namespace App\Core\BPMS\Events;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;

class ManuallyCreatedTask extends BaseBusinessEvent
{
    public function __construct(
        public Task $task,
        public User $creator,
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
}
