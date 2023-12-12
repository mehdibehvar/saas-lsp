<?php

namespace App\Modules\Support\Services\Notification\Handlers;

use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Services\Notification\Contracts\BaseHandler;

class TopicCreation extends BaseHandler
{
    protected string $keyOption = 'topics';

    public function send(): bool
    {
        if (
            !$this->options->exists() ||
            !$this->topic->status->isOpened()
        ) {
            return false;
        }

        $this->sendNotification($this->getMainTeacher());

        $i = 1;
        foreach ($this->getMentors() as $mentor) {
            $sendAt = now()->addMinutes($i * $this->options->getNotificationDelay());
            $this->sendDelayedNotification($mentor, $sendAt, fn(Topic $topic) => $topic->status->isOpened());
            $i++;
        }

        return true;
    }
}
