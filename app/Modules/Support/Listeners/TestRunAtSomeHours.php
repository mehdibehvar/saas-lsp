<?php

namespace Modules\Support\Listeners;

use App\Core\Notification\Email\MailService;

class TestRunAtSomeHours
{
    // just run in selected hours
    const ACTIVE_HOURS = [19, 21, 7, 9];

    public static function isValidHour()
    {
        $current_hour = date('H');
        if (! in_array($current_hour, self::ACTIVE_HOURS)) {
            return false;
        }

        return true;
    }

    public static function handle(): void
    {
        if (! self::isValidHour()) {
            return;
        }

        // TODO: send email.
        //MailService::send('avand.loghman+cron@gmail.com', ' تست ارسال ساعت: '.date('H'), 'simple');
    }
}
