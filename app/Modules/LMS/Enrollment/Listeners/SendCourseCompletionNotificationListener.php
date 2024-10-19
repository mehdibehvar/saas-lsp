<?php

namespace App\Modules\LMS\Enrollment\Listeners;

use App\Core\Notify\Services\EventNotification\BaseNotificationJobHandler;
use App\Modules\LMS\Enrollment\Events\CourseCompletedEvent;

class SendCourseCompletionNotificationListener extends BaseNotificationJobHandler
{
    public function handle(CourseCompletedEvent $event): void
    {
       $this->processNotification($event);
    }

    protected static function getNotificationKey(): string
    {
       return "course_complete_notification";
    }
}
