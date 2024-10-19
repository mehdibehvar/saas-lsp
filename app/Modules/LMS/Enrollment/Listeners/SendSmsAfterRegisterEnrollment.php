<?php

namespace App\Modules\LMS\Enrollment\Listeners;


use App\Core\Notify\Services\EventNotification\BaseNotificationJobHandler;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;

class SendSmsAfterRegisterEnrollment extends BaseNotificationJobHandler
{
    protected static function getNotificationKey(): string
    {
        return 'after_user_registered';
    }

    public function handle(EnrollmentRegistered $event): void
    {
        $this->processNotification($event);
    }
}
