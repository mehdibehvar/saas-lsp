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

namespace App\Core\Notify\Providers;

use App\Core\Notify\Listeners\BusinessEventNotifier;
use App\Core\Notify\Listeners\SendSmsAfterRegisterEnrollment;
use App\Core\Notify\Services\SmsCode\Events\NewSmsCodeReceived;
use App\Core\Notify\Services\SmsCode\Listeners\SmsCodeReceivedHandler;
use App\Core\Platform\Event\Entities\Event;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use App\Services\EventsMapService;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as BaseEventServiceProvider;

class EventServiceProvider extends BaseEventServiceProvider
{
    protected $listen = [
        NewSmsCodeReceived::class => [
            SmsCodeReceivedHandler::class,
        ],
        EnrollmentRegistered::class => [
            SendSmsAfterRegisterEnrollment::class,
        ],
    ];

    public function listens()
    {
        $listen = [];
        $events = EventsMapService::getInstance()->getEvents();
        if (!empty($events)) {
            foreach ($events as $event) {
                $listen[$event] = [BusinessEventNotifier::class];
            }
        }

        return array_merge($listen, $this->listen);
    }
}
