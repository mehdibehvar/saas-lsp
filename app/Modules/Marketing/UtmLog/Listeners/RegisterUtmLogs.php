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
     * User Registered
     * Create cart
     * payment paid
     * TODO: register lied
     * product enrollment
     * course enrollment
     * create comment
     * create task
     * ---------------------
     * Entity types:
     * users
     * salesflow_carts
     * lms_enrollments
     * salesflow_payments
     * core_comments
     * bpms_tasks
     */
    public function handle(BusinessEvent $event): void
    {
        $utm = Cookie::get(config('utmLog.utm_log_cookie_name'));
        if (!$utm) {
            return;
        }
        $utm = json_decode($utm, true);
        if (empty($utm) || !isset($utm['campaign'])) {
            return;
        }
        $actor = BusinessEventUtil::getActor($event);
        $entity = BusinessEventUtil::getEntity($event);
        $userAgentInfo = ParseUserAgent::getInfo(request()->header('user-agent'));
        $utmData = (new UtmLogData($entity, $utm['campaign']))
            ->setUserId($actor?->id)
            ->setSource($utm['source'] ?? null)
            ->setMedium($utm['medium'] ?? null)
            // TODO: More detailed information about the device is needed.
            ->setDevice($userAgentInfo['device'])
            ->setUserAgentInfo($userAgentInfo)
            ->setIp(request()->ip());

        $utmLog = new UtmLog();
        $utmLog->prepareUtmLog($utmData);
        $utmLog->save();
    }
}
