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
 * @property array<string, string>                   $inputs
 * @property array<string, BaseNotificationTemplate> $templates
 */
class NotificationRecipientDto
{
    private array $templates = [];

    public function __construct(
        private readonly NotificationContent $content,
        private readonly array $inputs,
        private int $delay = 0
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

    public function getUserId(): ?int
    {
        return $this->inputs['user_id'] ?? null;
    }

    public function getEmail(): ?string
    {
        return $this->inputs[NotificationChannel::EMAIL->value] ?? null;
    }

    public function getMobile(): ?string
    {
        return $this->inputs[NotificationChannel::SMS->value] ?? null;
    }

    public function getTelegramChatId(): ?string
    {
        return $this->inputs[NotificationChannel::TELEGRAM->value] ?? null;
    }

    public function getAllRecipientData(): array
    {
        return $this->getInputs();
    }

    public function getDelay(): int
    {
        return $this->delay;
    }

    public function setDelay(int $delay): self
    {
        $this->delay = $delay;

        return $this;
    }

    public function getRecipientData(): array
    {
        $recipientData = $this->inputs;
        unset(
            $recipientData['user_id'],
            $recipientData[NotificationChannel::EMAIL->value],
            $recipientData[NotificationChannel::SMS->value],
            $recipientData[NotificationChannel::TELEGRAM->value]
        );

        return $recipientData;
    }
}
