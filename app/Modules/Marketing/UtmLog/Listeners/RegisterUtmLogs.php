<?php

namespace App\Modules\Marketing\UtmLog\Listeners;

use App\Core\ActionLog\Utilities\ParseUserAgent;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Modules\Marketing\UtmLog\DTOs\UtmLogData;
use App\Modules\Marketing\UtmLog\Entities\UtmLog;
use Illuminate\Support\Facades\Cookie;

class RegisterUtmLogs
{
    /*
     * Actions:
     * Create cart
     * payment paid
     * TODO: register lied
     * product enrollment
     * course enrollment
     * create comment
     * ---------------------
     * Entity types:
     * users
     * salesflow_carts
     * lms_enrollments
     * salesflow_payments
     * core_comments
     */
    public function handle(BusinessEvent $event): void
    {
        // TODO: Cookie always is null.
        $utm = Cookie::get(config('utmLog.utm_log_cookie_name'));
        if (!$utm) {
            return;
        }
        $utm = json_decode($utm, true);
        if (empty($utm)) {
            return;
        }
        $source = $utm['source'] ?? '';
        $entity = BusinessEventUtil::getEntity($event);
        $utmData = (new UtmLogData($entity, $source))
            ->setUserId($event->user->id)
            ->setCampaign($utm['campaign'] ?? null)
            ->setMedium($utm['medium'] ?? null)
            // TODO: set device data.
            ->setUserAgentInfo(ParseUserAgent::getInfo(request()->header('user-agent')))
            ->setIp(request()->ip());

        $utmLog = new UtmLog;
        $utmLog->prepareUtmLog($utmData);
        $utmLog->save();
    }
}
