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

namespace App\Modules\Marketing\UtmLog\Listeners;

use App\Core\ActionLog\Utilities\ParseUserAgent;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\BusinessEvent\EventFetcher;
use App\Modules\Marketing\UtmLog\DTOs\UtmLogData;
use App\Modules\Marketing\UtmLog\Entities\UtmLog;
use App\Core\General\Services\BusinessEvent\EventActorExtractor;
use App\Core\General\Services\BusinessEvent\EventEntityExtractor;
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
        $actor         = EventActorExtractor::getActor($event);
        $entity        = EventEntityExtractor::getEntity($event);
        $userAgentInfo = ParseUserAgent::fromRequest(request());
        $utmData       = (new UtmLogData($entity, $utm['campaign']))
            ->setUserId($actor?->id)
            ->setSource($utm['source'] ?? null)
            ->setMedium($utm['medium'] ?? null)
            // TODO: More detailed information about the device is needed.
            ->setDevice($userAgentInfo['device']['type'] ?? 'unknown')
            ->setUserAgentInfo($userAgentInfo)
            ->setIp(request()->ip())
        ;

        $utmLog = new UtmLog();
        $utmLog->prepareUtmLog($utmData);
        $utmLog->save();
    }
}
