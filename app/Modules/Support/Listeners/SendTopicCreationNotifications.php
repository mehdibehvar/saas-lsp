<?php

namespace App\Modules\Support\Listeners;

use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Notifications\SupportNotification;
use App\Modules\Support\Contracts\SupportNotificationHandler;
use Illuminate\Support\Facades\Notification;

class SendTopicCreationNotifications extends SupportNotificationHandler
{
    public function handle($event): void
    {
        if (!$this->existsTopicOptions()) {
            return;
        }

        /* @var Topic $topic */
        $topic = $event->topic;
        $topicOptions = $this->getTopicOptions();

        $teacher = $this->getMainTeacher($topic, !empty($topicOptions['send_to_teachers']));
        if (!is_null($teacher)) {
            Notification::send($teacher, new SupportNotification($event, $topicOptions));
        }

        $mentors = $this->getMentors(
            $topic,
            $topicOptions['mentor_count'] ?? 1,
            empty($topicOptions['send_to_mentors'])
        );

        $i = 1;
        foreach ($mentors as $mentor) {
            dispatch(function () use ($event, $mentor, $topicOptions) {
                /* @var Topic $topic */
                $topic = $event->topic;
                $topic->fresh();
                // Only if topic has not received a reply before.
                if ($topic->status->isOwnerReplied()) {
                    Notification::sendNow($mentor, new SupportNotification($event, $topicOptions));
                }
            })->delay(now()->addMinutes($i * config('support.notification_delay', 3)));
            $i++;
        }
    }
}
