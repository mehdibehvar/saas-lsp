<?php

namespace App\Modules\LMS\Enrollment\Listeners;

use App\Core\Notify\Services\EventNotification\BaseNotificationJobHandler;

class SendExamResultNotificationListener extends BaseNotificationJobHandler
{

    public function handle($event): void
    {

    }

    protected static function getNotificationKey(): string
    {
      return "after_test_result";
    }
}
