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

namespace App\Core\Notify\Services\InstantNotify\DTOs;

use Illuminate\Contracts\Support\Arrayable;

class ContentDto implements Arrayable
{
    // Notify options
    public ?string $mailTitle;

    public ?string $mailContent;

    public ?string $smsContent;

    public ?string $appContent;

    public ?string $telegramContent;

    public function __construct(
        public array $channels,
        public string $title
    ) {
    }

    public function setMailTitle(?string $mailTitle): self
    {
        $this->mailTitle = $mailTitle;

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

    public function toArray()
    {
        return [
            'title'           => $this->title,
            'channels'        => $this->channels,
            'titleMail'       => $this->mailTitle,
            'contentMail'     => $this->mailContent,
            'contentSms'      => $this->smsContent,
            'contentApp'      => $this->appContent,
            'contentTelegram' => $this->telegramContent,
        ];
    }
}
