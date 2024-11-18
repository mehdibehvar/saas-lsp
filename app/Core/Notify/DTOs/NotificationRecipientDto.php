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
        private readonly array $recipientData,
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

    public function getUserId(): ?int
    {
        return $this->recipientData['user_id']
            ?? $this->recipientData['id']
            ?? null;
    }

    public function getEmail(): ?string
    {
        return $this->recipientData['email']
            ?? $this->recipientData['mail']
            ?? null;
    }

    public function getMobile(): ?string
    {
        return $this->recipientData['mobile']
            ?? $this->recipientData['sms']
            ?? null;
    }

    public function getTelegramChatId(): ?string
    {
        return $this->recipientData['telegram']
            ?? $this->recipientData['telegram_id']
            ?? $this->recipientData['telegram_chat_id']
            ?? null;
    }

    public function getRecipientData(): array
    {
        return $this->recipientData;
    }
}
