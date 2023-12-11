<?php

namespace App\Modules\Support\Services\Notification\Handlers;

// TODO: Completed reminder after refactor Notification module.
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Services\Notification\Contracts\BaseHandler;

class Reminder extends BaseHandler
{
    protected string $keyOption = 'reminder';

    public function send(): bool
    {
        if (
            !$this->options->exists() ||
            $this->topic->status->isResolved() ||
            $this->topic->status->isClosed()
        ) {
            return false;
        }

        $this->sendNotification($this->getMainTeacher());

        $i = 1;
        foreach ($this->getMentors() as $mentor) {
            $sendAt = now()->addMinutes($i * $this->options->getNotificationDelay());
            $this->sendDelayedNotification(
                $mentor,
                $sendAt,
                fn(Topic $topic) => !$topic->status->isResolved() && !$topic->status->isClosed()
            );
            $i++;
        }

        return true;
    }
}
