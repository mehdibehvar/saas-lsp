<?php

namespace App\Modules\CMS\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendFileShortLinkNotification extends Notification
{
    use Queueable;

    public function __construct(private $channel, private string $to, private string $shortLink)
    {
    }

    public function via($notifiable)
    {
        return $this->channel;
    }

    public function toSms($notifiable)
    {
        return [
            'type' => 'pattern',
            'to' => [$this->to],
            'data' => [
                'token' => $this->shortLink,
            ],
            'template-slug' => config('services.sms.pattern'),
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Hook file')
            ->line('Short link')
            ->line("<p>code: <strong>{$this->shortLink}</strong></p>");
    }
}
