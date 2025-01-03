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

namespace App\Core\Notify\Listeners;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\EventFetcher;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Repositories\EventNotifyConfigRepository;
use App\Core\Notify\Services\EventNotifyConfig\EventNotifyConfigSender;
use App\Core\General\Services\BusinessEvent\EventEntityExtractor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class BusinessEventNotifier implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    public function __construct(
        private readonly EventNotifyConfigSender     $eventNotifyConfigSender,
        private readonly EventNotifyConfigRepository $repository
    ) {
    }

    public function handle(BusinessEvent $businessEvent): void
    {
        $currentEvent = EventFetcher::fetchByClass($businessEvent);
        $eventEntity  = EventEntityExtractor::getEntity($businessEvent);
        $eventNotifyConfigs = $this->repository->getNotifications($currentEvent, $eventEntity);

        foreach ($eventNotifyConfigs as $eventNotifyConfig) {
            $this->handleEventNotifyConfig(
                businessEvent    : $businessEvent,
                eventNotifyConfig: $eventNotifyConfig,
            );
        }
    }

    private function handleEventNotifyConfig(
        BusinessEvent     $businessEvent,
        EventNotifyConfig $eventNotifyConfig,
    ): void {
        $targetUsers = TargetUsers::resolveTargetUsers(
            $businessEvent,
            $eventNotifyConfig->user_id_column
        );

        if ($targetUsers->isEmpty()) {
            return;
        }

        if (! ActionConditions::checkEventConditions(
            $businessEvent,
            $eventNotifyConfig->condition
        )) {
            return;
        }

        $this->eventNotifyConfigSender->dispatch(
            $eventNotifyConfig,
            $businessEvent,
            $targetUsers
        );
    }
}
