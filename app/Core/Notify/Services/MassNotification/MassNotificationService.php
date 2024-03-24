<?php

declare(strict_types=1);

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

use App\Core\Notify\DTOs\AnonymousNotification as AnonymousNotificationDto;
use App\Core\Notify\DTOs\MassNotificationData;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\Entities\MassNotification as MassNotificationModel;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Repositories\MassNotificationRepository;
use App\Core\Notify\Services\MassNotification\Exceptions\MassException;
use App\Core\Notify\Services\Notification\NotificationCreator;
use App\Core\User\Facades\UserService;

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

    public function handle(MassNotificationModel $massNotification): MassNotificationModel
    {
        $userFinder = new UserFinder($this->massData->getSendTo(), $this->massData->getRejectFor());
        $userInfo = $userFinder->getUserInfo();

        if (\count($userInfo) === 0) {
            throw MassException::noRecipientFound();
        }
        $chanels = $this->content->getChannels();
        $users = $this->setUsers($userInfo, $chanels);

        $notificationData = (new NotificationData($this->content, $users, NotificationType::Mass))
            ->setTiming($this->massData->getTiming());

        if ($massNotification->exists) {
            $notification = $massNotification->notification;
        }

        $notificationModel = resolve(NotificationCreator::class)
            ->handle($notificationData, $notification ?? null);

        return $this->store($notificationModel, $massNotification);
    }

    protected function store($notificationModel, MassNotificationModel $massNotification): MassNotificationModel
    {
        $massRepo = resolve(MassNotificationRepository::class);
        $bundle = $this->massData->getTiming()?->getBundle();
        $data = [
            'creator_id' => $massNotification->creator_id ?? UserService::userId(),
            'notification_id' => $notificationModel->id,
            'send_to' => $this->massData->getSendTo()->toArray(),
            'reject_for' => $this->massData->getRejectFor()->toArray(),
            'type' => $this->massData->getTiming()->getType(),
            'send_group_count' => $bundle->getSize() ?? 100,
            'send_group_delay' => $bundle->getDelay() ?? 0,
            'start_at' => $this->massData->getTiming()->getSendAt(),
        ];

        if ($massNotification->exists) {
            return $massRepo->update($data, $massNotification->id);
        }

        return $massRepo->create($data);
    }

    /**
     * @param mixed $user
     * @param mixed $chanels
     *
     * @throws MassException
     */
    private function userIsValid(array $user,array $chanels): bool
    {
        $both = (\in_array('email', $chanels, true) && \in_array('sms', $chanels, true));
        $info = $this->infoIsSet($user, $chanels);
        if ($both || $info) {
            return true;
        }

        return false;
    }

    private function infoIsSet(array $user,array $chanels): bool
    {
        $email = $this->emailIsSet($user, $chanels);
        $mobile = $this->mobileIsSet($user, $chanels);
        if ($email || $mobile) {
            return true;
        }

        return false;
    }

    private function emailIsSet(array $user,array $chanels): bool
    {
        if (\in_array('email', $chanels, true) && $user['email'] !== null) {
            return true;
        }

        return true;
    }

    private function mobileIsSet(array $user,array $chanels): bool
    {
        return \in_array('sms', $chanels, true) && $user['mobile'] !== null;
    }

    private function setUsers(array $userInfo,array $chanels): array
    {
        $users = [];
        foreach ($userInfo as $user) {
            if ($this->userIsValid($user, $chanels)) {
                $inputs = [
                    NotificationChannel::ID->value => $user['id'],
                    NotificationChannel::EMAIL->value => $user['email'],
                    NotificationChannel::SMS->value => $user['mobile'],
                ];
                $users[] = new AnonymousNotificationDto($this->content, $inputs);
            }
        }

        return $users;
    }
}
