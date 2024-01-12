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

namespace App\Modules\CMS\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendFileShortLinkNotification extends Notification
{
    use Queueable;

    public function __construct(
        private $channel,
        private string $toUser,
        private string $shortLink
    ) {
    }

    public function via($notifiable)
    {
        return $this->channel;
    }

    public function toSms($notifiable)
    {
        return [
            'type' => 'pattern',
            'to'   => [$this->toUser],
            'data' => [
                'token' => $this->shortLink,
            ],
            'template-slug' => config('services.sms.pattern'),
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage())
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Hook file')
            ->line('Short link')
            ->line("<p>code: <strong>{$this->shortLink}</strong></p>")
        ;
    }
}
