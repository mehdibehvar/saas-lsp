<?php

namespace App\Modules\Support\Services\Notification\Handlers;

use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Services\Notification\Contracts\BaseHandler;

class OwnerReplied extends BaseHandler
{
    protected string $keyOption = 'owner_reply';

    public function send(): bool
    {
        if (!$this->options->exists()) {
            return false;
        }

        $this->sendNotification($this->getMainTeacher());

        $i = 1;
        foreach ($this->getMentors() as $mentor) {
            $sendAt = now()->addMinutes($i * $this->options->getNotificationDelay());
            $this->sendDelayedNotification($mentor, $sendAt, fn(Topic $topic) => $topic->status->isOwnerReplied());
            $i++;
        }

        return true;
    }
}
