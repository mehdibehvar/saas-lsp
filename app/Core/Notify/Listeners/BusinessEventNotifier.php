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
use App\Core\General\Services\BusinessEvent\EventUtility;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\Notify\Entities\EventNotification;
use App\Core\Notify\Repositories\EventNotificationRepository;
use App\Core\Notify\Services\EventNotification\EventNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class BusinessEventNotifier implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    public function __construct(
        private readonly EventNotificationService $manager,
        private readonly EventNotificationRepository $repository
    ) {
    }

    public function handle(BusinessEvent $businessEvent): void
    {
        $currentEvent = EventUtility::getEvent(\get_class($businessEvent));
        if (null === $currentEvent || !EventUtility::validateEntityVarName($businessEvent)) {
            return;
        }

        $eventEntity        = EventUtility::getEntity($businessEvent);
        $eventNotifications = $this->repository->getNotifications($currentEvent, $eventEntity);

        foreach ($eventNotifications as $eventNotification) {
            $this->handleEventNotification(
                businessEvent: $businessEvent,
                eventNotification: $eventNotification,
            );
        }
    }

    private function handleEventNotification(
        BusinessEvent $businessEvent,
        EventNotification $eventNotification,
    ): void {
        $targetUsers = TargetUsers::resolveTargetUsers(
            $businessEvent,
            $eventNotification->user_id_column
        );

        if ($targetUsers->isEmpty()) {
            return;
        }

        if (! ActionConditions::checkEventConditions(
            $businessEvent,
            $eventNotification->condition
        )) {
            return;
        }

        $this->manager->sendNotifications(
            $eventNotification,
            $businessEvent,
            $targetUsers
        );
    }
}
