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

use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use Illuminate\Contracts\Support\Arrayable;

class NotifyContent implements Arrayable
{
    private ?string $subject = null;

    private EmailTheme $mailTheme = EmailTheme::Default;

    private ?string $mailContent = null;

    private ?string $smsContent = null;

    private ?string $appContent = null;

    private ?string $telegramContent = null;

    private ?int $notificationId = null;

    public function __construct(
        private readonly array $channels,
        private readonly string $title
    ) {
    }

    public function setSubject(?string $subject): self
    {
        $this->subject = $subject;

        return $this;
    }

    public function setMailTheme(string|EmailTheme|null $mailTheme): self
    {
        if (empty($mailTheme)) {
            return $this;
        }
        $this->mailTheme = is_string($mailTheme)
            ? EmailTheme::from($mailTheme)
            : $mailTheme;

        return $this;
    }

    public function setMailContent(?string $mailContent): self
    {
        $this->mailContent = $mailContent;

        return $this;
    }

    public function setSmsContent(?string $smsContent): self
    {
        $this->smsContent = $smsContent;

        return $this;
    }

    public function setAppContent(?string $appContent): self
    {
        $this->appContent = $appContent;

        return $this;
    }

    public function setTelegramContent(?string $telegramContent): self
    {
        $this->telegramContent = $telegramContent;

        return $this;
    }

    public function setNotificationId(?int $notificationId): self
    {
        $this->notificationId = $notificationId;

        return $this;
    }

    public function getChannelMessage(NotificationChannel|string $channel): string
    {
        $channel = is_string($channel) ? NotificationChannel::from($channel) : $channel;

        return match ($channel) {
            NotificationChannel::EMAIL    => $this->mailContent,
            NotificationChannel::SMS      => $this->smsContent,
            NotificationChannel::INAPP    => $this->appContent,
            NotificationChannel::TELEGRAM => $this->telegramContent,
        };
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function getMailTheme(): EmailTheme
    {
        return $this->mailTheme;
    }

    public function getChannels(): array
    {
        return $this->channels;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function toArray(): array
    {
        return [
            'title'           => $this->title,
            'channels'        => $this->channels,
            'titleMail'       => $this->subject,
            'contentMail'     => $this->mailContent,
            'contentSms'      => $this->smsContent,
            'contentApp'      => $this->appContent,
            'contentTelegram' => $this->telegramContent,
        ];
    }

    public function getNotificationId(): ?int
    {
        return $this->notificationId;
    }
}
