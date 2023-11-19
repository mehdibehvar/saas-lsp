<?php

namespace App\Core\Notification\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use NotificationChannels\Telegram\TelegramMessage;
use Illuminate\Notifications\Notification;

class InstantNotification extends Notification
{
    use Queueable;

    public function __construct(protected array $notificationMessage)
    {
    }

    public function via($notifiable)
    {
        return $this->notificationMessage['channels'];
    }

    public function toMail($notifiable)
    {
        $lines = preg_split('/\n|\r/', $this->notificationMessage['content_mail'], -1, PREG_SPLIT_NO_EMPTY);

        return (new MailMessage)
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject($this->notificationMessage['payload']['mail_title'])
            ->markdown('vendor.notifications.email', [
                'level' => null,
                'introLines' => $lines,
                'outroLines' => [],
            ]);
    }

    public function toArray($notifiable)
    {
        return [
            'title' => $this->notificationMessage['title'],
            'content' => preg_split('/\n|\r/', $this->notificationMessage['content_app'], -1, PREG_SPLIT_NO_EMPTY),
        ];
    }

    public function toSms($notifiable)
    {
        return [
            'type' => 'message',
            'to' => [$notifiable->mobile],
            'message' => $this->notificationMessage['content_sms'],
        ];
    }

    public function toTelegram($notifiable)
    {
        $content = preg_split('/\n|\r/', $this->notificationMessage['content_telegram'], -1, PREG_SPLIT_NO_EMPTY);

        return TelegramMessage::create()
            ->to($notifiable->telegram_user_id)
            ->content($content);
    }
}
