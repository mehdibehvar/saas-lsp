<?php

namespace App\Modules\Support\Services\Notification;

use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Services\Notification\Handlers\OtherReplied;
use App\Modules\Support\Services\Notification\Handlers\OwnerReplied;
use App\Modules\Support\Services\Notification\Handlers\TopicCreation;

class TopicNotificationManager
{
    public function __construct(private readonly Topic $topic)
    {
    }

    public function handle(): bool
    {
        // TODO: Check that the notification has not been sent before
        if ($this->topic->replies()->count() == 0) {
            return (new TopicCreation($this->topic))->send();
        }

        if ($this->topic->status->isOwnerReplied()) {
            return (new OwnerReplied($this->topic))->send();
        }

        if ($this->topic->status->isOtherReplied()) {
            return (new OtherReplied($this->topic))->send();
        }

        // TODO: Send reminder notification after refactor Notification module.
        // TODO: Check if there is a need to remind or not
        // return (new Reminder($this->topic))->send();
        return false;
    }
}
