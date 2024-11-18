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

namespace App\Core\Notify\Services\MassNotification;

use App\Core\Notify\DTOs\MassNotificationData;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\MassNotification as MassNotificationModel;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Enums\TimingType;
use App\Core\Notify\Repositories\MassNotificationRepository;
use App\Core\Notify\Services\MassNotification\Exceptions\MassException;
use App\Core\Notify\Services\Notification\NotificationCreator;
use Illuminate\Support\Facades\Auth;

/**
 * @property array<int> $userIds
 */
class MassNotificationService
{
    public function __construct(
        private readonly MassNotificationData $massData,
        private readonly NotificationContent $content,
    ) {
    }

    /**
     * @throws MassException
     */
    public function handle(MassNotificationModel $massNotification, bool $withDuplicatedUsers = false): MassNotificationModel
    {
        $userFinder = new RecipientFinder(
            $this->massData->getSendTo(),
            $this->massData->getRejectFor(),
            $withDuplicatedUsers
        );
        $userInfo = $userFinder->getRecipientsInfo();

        if (0 === \count($userInfo)) {
            throw MassException::noRecipientFound();
        }

        $notificationData = new NotificationData(
            $this->content,
            $this->getRecipients($userInfo),
            NotificationType::Mass
        );
        $notificationData->setTiming($this->massData->getTiming());

        if ($massNotification->exists) {
            $notification = $massNotification->notification;
        }

        $notificationData->getContent()->setNotificationId($notification->id ?? null);
        $notificationModel = resolve(NotificationCreator::class)
            ->handle($notificationData)
        ;

        return $this->store($notificationModel, $massNotification);
    }

    protected function store($notificationModel, MassNotificationModel $massNotification): MassNotificationModel
    {
        $massRepo = resolve(MassNotificationRepository::class);
        $bundle   = $this->massData->getTiming()?->getBundle();
        $data     = [
            'creator_id'       => $massNotification->creator_id ?? Auth::id(),
            'notification_id'  => $notificationModel->id,
            'send_to'          => $this->massData->getSendTo()->toArray(),
            'reject_for'       => $this->massData->getRejectFor()?->toArray(),
            'type'             => $this->massData->getTiming()->getType()       ?? TimingType::Now,
            'send_group_count' => $bundle->getSize()                ?? 100,
            'send_group_delay' => $bundle->getDelay()               ?? 0,
            'start_at'         => $this->massData->getTiming()->getSendAt() ?? now(),
        ];

        if ($massNotification->exists) {
            return $massRepo->update($data, $massNotification->id);
        }

        return $massRepo->create($data);
    }

    private function getRecipients(array $userInfo): array
    {
        $recipients = [];
        foreach ($userInfo as $data) {
            $recipients[] = new NotificationRecipientDto($this->content, $data);
        }

        return $recipients;
    }
}
