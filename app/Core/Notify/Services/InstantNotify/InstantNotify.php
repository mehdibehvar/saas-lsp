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

namespace App\Core\Notify\Services\InstantNotify;

use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\DTOs\NotificationInstantDTO;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Services\NotificationService\NotificationService;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use http\Exception\RuntimeException;
use Illuminate\Database\Eloquent\Builder;

class InstantNotify
{
    public function __construct(
        private readonly NotificationInstantDTO $notificationData
    ) {
    }

    public function handle(): void
    {
        /** @var array<int> $userIds */
        $userIds = match ($this->notificationData->type) {
            'positions' => $this->getUsersHavePositions(),
            'users'     => $this->notificationData->userIds,
            'entities'  => $this->getUsersHaveEntities(),
            default     => throw new RuntimeException('Notification instant type is invalid!'),
        };
        $this->createNotifications($userIds);
    }

    /**
     * @return array<int>
     */
    public function getUsersHaveEntities(): array
    {
        return match ($this->notificationData->entityType) {
            'shop_products' => $this->getUsersHaveShopProducts(),
            'hlms_products', 'lms_products' => $this->getUsersEnrolledEntities(),
            default => throw new RuntimeException('Notification instant entity type is invalid!'),
        };
    }

    /**
     * @return array<int>
     */
    public function getUsersHaveShopProducts(): array
    {
        return Cart::query()
            ->select(['user_id'])
            ->where('status', '=', CartStatus::PAID)
            ->whereHas('items', function (Builder $query): void {
                $query->where('entity_type', '=', $this->notificationData->entityType)
                    ->whereIn('entity_id', $this->notificationData->entityIds)
                ;
            })
            ->pluck('user_id')
            ->toArray()
        ;
    }

    /**
     * @return array<int>
     */
    public function getUsersEnrolledEntities(): array
    {
        return Enrollment::query()
            ->select(['user_id'])
            ->where('entity_type', '=', $this->notificationData->entityType)
            ->whereIn('entity_id', $this->notificationData->entityIds)
            ->pluck('user_id')
            ->toArray()
        ;
    }

    /**
     * @return array<int>
     */
    public function getUsersHavePositions(): array
    {
        $positionTable = (new Position)->getTable();
        $employeeTable = (new Employee)->getTable();

        return Employee::active()
            ->select(['user_id'])
//            ->select(["{$employeeTable}.user_id as user_id", "{$positionTable}.name_fa as title"])
            ->join($positionTable, "{$positionTable}.id", '=', "{$employeeTable}.position_id")
            ->where(function (Builder $query): void {
                $jsonPositionIds = json_encode($this->notificationData->positionIds);
                $query->whereIn('position_id', $this->notificationData->positionIds)
                    ->orWhereRaw("JSON_OVERLAPS(other_positions, '{$jsonPositionIds}')");
            })
//            ->pluck('title', 'user_id')
            ->pluck('user_id')
            ->toArray()
        ;
    }

    private function getMessages(): array
    {
        $messages = [];
        foreach ($this->notificationData->channels as $channel) {
            $messages[$channel] = match ($channel) {
                NotificationChannel::MAIL->value     => $this->notificationData->mailContent,
                NotificationChannel::SMS->value      => $this->notificationData->smsContent,
                NotificationChannel::APP->value      => $this->notificationData->appContent,
                NotificationChannel::TELEGRAM->value => $this->notificationData->telegramContent,
            };
        }

        return $messages;
    }

    private function createNotifications(array $userIds): void
    {
        $messages = $this->getMessages();
        foreach ($this->notificationData->channels as $channel) {
            $notificationChannel = NotificationChannel::from($channel);
            if (!isset($messages[$channel])) {
                continue;
            }
            $templateNotification = $notificationChannel->getNotificationTemplate();
            $templateNotification->setMessages([
                config('app.locale') => $messages[$channel],
            ]);
            $notificationDto = (new NotificationDto($templateNotification))
                ->setTitle($this->notificationData->title)
                ->setSubject($this->notificationData->mailTitle)
                ->setType($notificationChannel->getNotificationType()->name)
                ->setUsers($userIds);

            resolve(NotificationService::class)
                ->createNotification($notificationDto);
        }
    }
}
