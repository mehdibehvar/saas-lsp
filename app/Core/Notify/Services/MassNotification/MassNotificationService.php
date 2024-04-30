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
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\MassNotification as MassNotificationModel;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Enums\TimingType;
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

        if (\count($userInfo) === 0) {
            throw MassException::noRecipientFound();
        }
        $channels = $this->content->getChannels();
        $recipients = $this->getRecipients($userInfo, $channels);

        $notificationData = (new NotificationData($this->content, $recipients, NotificationType::Mass))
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
            'reject_for' => $this->massData->getRejectFor()?->toArray(),
            'type' => $this->massData->getTiming()->getType() ?? TimingType::Now,
            'send_group_count' => $bundle->getSize() ?? 100,
            'send_group_delay' => $bundle->getDelay() ?? 0,
            'start_at' => $this->massData->getTiming()->getSendAt() ?? now(),
        ];

        if ($massNotification->exists) {
            return $massRepo->update($data, $massNotification->id);
        }

        return $massRepo->create($data);
    }

    private function emailIsSet(array $recipientData, array $channels): bool
    {
        return ! empty($recipientData['email'])
            && is_valid_email($recipientData['email'])
            && \in_array('email', $channels, true);
    }

    private function mobileIsSet(array $recipientData, array $channels): bool
    {
        return ! empty($recipientData['mobile'])
            && is_valid_mobile($recipientData['mobile'])
            && \in_array('sms', $channels, true);
    }

    private function telegramIsSet(array $recipientData, array $channels): bool
    {
        return ! empty($recipientData['telegram_chat_id'])
            && \in_array('telegram', $channels, true);
    }

    private function getRecipients(array $userInfo, array $channels): array
    {
        $recipients = [];
        foreach ($userInfo as $data) {
            $inputs = $this->setInputs($data, $channels);

            if (!empty($inputs)) {
                $inputs['user_id'] = $data['id'] ?? null;
                $inputs['username'] = $data['username'] ?? null;
                $inputs['display_name'] = $data['display_name'] ?? null;
                $recipients[] = new NotificationRecipientDto($this->content, $inputs);
            }
        }

        return $recipients;
    }

    private function setInputs(array $recipientData, array $channels): array
    {
        $inputs = [];
        if ($this->emailIsSet($recipientData, $channels)) {
            $inputs[NotificationChannel::EMAIL->value] = $recipientData['email'];
        }
        if ($this->mobileIsSet($recipientData, $channels)) {
            $inputs[NotificationChannel::SMS->value] = $recipientData['mobile'];
        }
        if ($this->telegramIsSet($recipientData, $channels)) {
            $inputs[NotificationChannel::TELEGRAM->value] = $recipientData['telegram_chat_id'];
        }
        if (\in_array('inapp', $channels, true)) {
            $inputs[NotificationChannel::INAPP->value] = true;
        }

        return $inputs;
    }
}
