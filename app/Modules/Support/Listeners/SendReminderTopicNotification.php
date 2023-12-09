<?php

namespace App\Modules\Support\Listeners;

use App\Modules\Support\Contracts\SupportNotificationHandler;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Notifications\SupportNotification;
use Illuminate\Support\Facades\Notification;

// TODO: Completed reminder after refactor Notification module.
class SendReminderTopicNotification extends SupportNotificationHandler
{
    public function handle($event): void
    {
        if (!$this->existsReminderTopicOptions()) {
            return;
        }

        /* @var Topic $topic */
        $topic = $event->topic;
        $reminderOptions = $this->getReminderTopicOptions();

        $teacher = $this->getMainTeacher($topic, !empty($reminderOptions['send_to_teachers']));
        if (!is_null($teacher)) {
            Notification::send($teacher, new SupportNotification($event, $reminderOptions));
        }

        $mentors = $this->getMentors(
            $topic,
            $reminderOptions['mentor_count'] ?? 1,
            empty($reminderOptions['send_to_mentors'])
        );

        $i = 1;
        foreach ($mentors as $mentor) {
            dispatch(function () use ($event, $mentor, $reminderOptions) {
                /* @var Topic $topic */
                $topic = $event->topic;
                $topic->fresh();
                // Only if topic has not received a reply before.
                if ($topic->status->isOwnerReplied()) {
                    Notification::sendNow($mentor, new SupportNotification($event, $reminderOptions));
                }
            })->delay(now()->addMinutes($i * config('support.notification_delay', 3)));
            $i++;
        }
    }
}
