<?php

namespace App\Core\Notify\DTOs;

use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\Channel;
use Illuminate\Contracts\Support\Arrayable;

class NotificationContent implements Arrayable
{
    private ?string $subject;

    private EmailTheme $mailTheme = EmailTheme::Simple;

    private ?string $mailContent;

    private ?string $smsContent;

    private ?string $appContent;

    private ?string $telegramContent;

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

    public function getMessages(): array
    {
        $messages = [];
        foreach ($this->channels as $channel) {
            $messages[$channel] = match ($channel) {
                Channel::EMAIL->value     => $this->mailContent,
                Channel::SMS->value      => $this->smsContent,
                Channel::INAPP->value      => $this->appContent,
                Channel::TELEGRAM->value => $this->telegramContent,
            };
        }

        return $messages;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function getMailTheme(): EmailTheme
    {
        return $this->mailTheme;
    }

    public function getMailContent(): ?string
    {
        return $this->mailContent;
    }

    public function getSmsContent(): ?string
    {
        return $this->smsContent;
    }

    public function getAppContent(): ?string
    {
        return $this->appContent;
    }

    public function getTelegramContent(): ?string
    {
        return $this->telegramContent;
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
