<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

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
        return 'course_complete_notification';
    }
}
