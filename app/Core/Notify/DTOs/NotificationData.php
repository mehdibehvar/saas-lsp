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

namespace App\Core\Notify\DTOs;

use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationVisibility;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\User\Entities\User;
use Carbon\Carbon;

/**
 * @property-read array<int> $userIds
 * @property array<string, BaseNotificationTemplate> $templates
 */
class NotificationData
{
    private array $templates = [];

    private ?NotificationTiming $timing = null;

    private int $lastTryTimeInHour;

    private int $maxTryCount;

    private bool $isForAllUsers = false;

    public function __construct(
        private readonly NotificationContent $content,
        private readonly array $userIds,
        private readonly NotificationType $type = NotificationType::Custom
    ) {
        $this->lastTryTimeInHour = config('notification.last_try_time_in_hour');
        $this->maxTryCount = config('notification.max_try_count');
    }

    public function addTemplate(NotificationChannel $channel, BaseNotificationTemplate $template): self
    {
        $this->templates[$channel->value] = $template;

        return $this;
    }

    public function setTiming(?NotificationTiming $timing): self
    {
        $this->timing = $timing;
        return $this;
    }

    public function setLastTryTimeInHour(int $lastTryTimeInHour): self
    {
        $this->lastTryTimeInHour = $lastTryTimeInHour;

        return $this;
    }

    public function setMaxTryCount(int $maxTryCount): self
    {
        $this->maxTryCount = $maxTryCount;

        return $this;
    }

    public function forAllUsers(): self
    {
        $this->isForAllUsers = true;

        return $this;
    }

    public function getContent(): NotificationContent
    {
        return $this->content;
    }

    public function getUserIds(): array
    {
        if ($this->isForAllUsers()) {
            return User::query()->pluck('id')->toArray();
        }

        return $this->userIds;
    }

    public function getChannelTemplate(NotificationChannel $channel): BaseNotificationTemplate
    {
        return $templates[$channel->value] ?? $channel->getDefaultTemplate($this->getContent());
    }

    public function getVisibility(): NotificationVisibility
    {
        return $this->isForAllUsers() ? NotificationVisibility::PUBLIC : NotificationVisibility::PRIVATE;
    }

    public function getTiming(): ?NotificationTiming
    {
        return $this->timing;
    }

    public function getLastTryTime(): Carbon
    {
        return Carbon::now()->addHours($this->lastTryTimeInHour);
    }

    public function getMaxTryCount(): int
    {
        return $this->maxTryCount;
    }

    public function getType(): NotificationType
    {
        return $this->type;
    }

    public function isPrivate(): bool
    {
        return !$this->isForAllUsers();
    }

    public function isForAllUsers(): bool
    {
        return $this->isForAllUsers;
    }
}
