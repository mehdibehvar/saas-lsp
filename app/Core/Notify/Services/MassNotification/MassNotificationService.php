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

use App\Core\Notify\DTOs\MassNotificationData;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\DTOs\UsersNotification as UsersNotificationDto;
use App\Core\Notify\Entities\MassNotification as MassNotificationModel;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Repositories\MassNotificationRepository;
use App\Core\Notify\Services\MassNotification\Exceptions\MassException;
use App\Core\Notify\Services\Notification\NotificationCreator;
use App\Core\User\Facades\UserService;
use phpDocumentor\Reflection\Types\Nullable;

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
        $userInfo = $userFinder->getUsersInfo();

        if (\count($userInfo) === 0) {
            throw MassException::noRecipientFound();
        }
        $channels = $this->content->getChannels();
        $users = $this->setUsers($userInfo, $channels);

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

    private function emailIsSet(array $user, array $channels): bool
    {
        return ! empty($user['email']) && is_valid_email($user['email']) && \in_array('email', $channels, true);
    }

    private function mobileIsSet(array $user, array $channels): bool
    {
        return ! empty($user['mobile']) && is_valid_mobile($user['mobile']) && \in_array('sms', $channels, true);
    }

    private function telegramIsSet(array $user, array $channels): bool
    {
        return ! empty($user['telegram_chat_id']) && \in_array('telegram', $channels, true);
    }

    private function setInputs(array $user, array $channels): array|Nullable
    {
        $inputs = [];
        if ($this->emailIsSet($user, $channels)) {
            $inputs[NotificationChannel::EMAIL->value] = $user['email'];
        }
        if ($this->mobileIsSet($user, $channels)) {
            $inputs[NotificationChannel::SMS->value] = $user['mobile'];
        }
        if ($this->telegramIsSet($user, $channels)) {
            $inputs[NotificationChannel::TELEGRAM->value] = $user['telegram'];
        }
        if (\in_array('inapp', $channels, true)) {
            $inputs[NotificationChannel::INAPP->value] = true;
        }

        return $inputs;
    }

    private function setUsers(array $userInfo, array $channels): array
    {
        $users = [];
        foreach ($userInfo as $user) {
            $inputs = $this->setInputs($user, $channels);

            if ($inputs !== null) {
                $inputs['id'] = $user['id'];
                $users[] = new UsersNotificationDto($this->content, $inputs);
            }
        }

        return $users;
    }
}
