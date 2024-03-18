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
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;

/**
 * @property-read array<string, string> $inputs
 * @property array<string, BaseNotificationTemplate> $templates
 */
class AnonymousNotification
{
    private array $templates = [];

    public function __construct(
        private readonly NotificationContent $content,
        private readonly array               $inputs,
    ) {
    }

    public function addTemplate(NotificationChannel $channel, BaseNotificationTemplate $template): self
    {
        $this->templates[$channel->value] = $template;

        return $this;
    }

    public function getChannelTemplate(NotificationChannel $channel): BaseNotificationTemplate
    {
        return $this->templates[$channel->value] ?? $channel->getDefaultTemplate($this->getContent());
    }

    public function getContent(): NotificationContent
    {
        return $this->content;
    }

    public function getInputs(): array
    {
        return $this->inputs;
    }

    public function getEmail(): string|null
    {
        return $this->inputs[NotificationChannel::EMAIL->value];
    }

    public function getMobile(): string|null
    {
        return $this->inputs[NotificationChannel::SMS->value];
    }

    public function getTelegramChatId(): string|null
    {
        return $this->inputs[NotificationChannel::TELEGRAM->value];
    }

    public function getUserId(): int|null
    {
        return $this->inputs[NotificationChannel::ID->value];
    }
}
