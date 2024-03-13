<?php

namespace App\Core\Notify\DTOs;

use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\NotificationChannel;
use Illuminate\Contracts\Support\Arrayable;

class NotificationContent implements Arrayable
{
    private bool $removeDuplicateUsers;
    private ?string $subject;

    private EmailTheme $mailTheme = EmailTheme::Default;

    private ?string $mailContent;

    private ?string $smsContent;

    private ?string $appContent;

    private ?string $telegramContent;

    public function __construct(
        private readonly array $channels,
        private readonly string $title
    ) {
    }

    public function setWithDuplicateUsers(?string $duplicate): self
    {
        if ($duplicate=="on"){
            $this->removeDuplicateUsers = true;
        }else {
            $this->removeDuplicateUsers = false;
        }
        return $this;
    }
    public function setSubject(?string $subject): self
    {
        $this->subject = $subject;

        return $this;
    }

    public function setMailTheme(?string $mailTheme): self
    {
        if (null === $mailTheme) {
            return $this;
        }
        $this->mailTheme = EmailTheme::from($mailTheme);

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

    public function getChannelMessage(NotificationChannel $channel): string
    {
        return match ($channel) {
            NotificationChannel::EMAIL => $this->mailContent,
            NotificationChannel::SMS => $this->smsContent,
            NotificationChannel::INAPP => $this->appContent,
            NotificationChannel::TELEGRAM => $this->telegramContent,
        };
    }


    public function getRemoveDuplicateUsers(): bool
    {
        return $this->removeDuplicateUsers;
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
}
