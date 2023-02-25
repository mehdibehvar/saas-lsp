<?php

namespace App\Core\Notification\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use NotificationChannels\Telegram\TelegramMessage;
use App\Core\Notification\Entities\NotificationMessage;
use Illuminate\Notifications\Notification;

class BusinessEventNotification extends Notification
{
    use Queueable;

    public function __construct(protected NotificationMessage $notificationMessage)
    {
    }

    public function via($notifiable)
    {
        return $this->notificationMessage->channels;
    }

    public function toMail($notifiable)
    {
        $content = $this->notificationMessage->content_mail;
        $lines = preg_split('/\n|\r/', $content, -1, PREG_SPLIT_NO_EMPTY);

        return (new MailMessage)
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject($this->notificationMessage->payload['title'])
            ->markdown('vendor.notifications.email', [
                'level' => null,
                'introLines' => $lines,
                'outroLines' => [],
            ]);
    }

    public function toArray($notifiable)
    {
        $content = $this->notificationMessage->content_app;

        return [
            'title' => $this->notificationMessage->title,
            'lines' => preg_split('/\n|\r/', $content, -1, PREG_SPLIT_NO_EMPTY),
        ];
    }

    public function toSms($notifiable)
    {
        return [
            'pattern' => 'xxxxxxxxxxxxx',
            'to' => [$notifiable->mobile],
            // pattern vars
            'input_data' => [
                'name' => $notifiable->display_name,
            ],
        ];
    }

    public function toTelegram($notifiable)
    {
        $content = $this->notificationMessage->content_app;
        $content = preg_split('/\n|\r/', $content, -1, PREG_SPLIT_NO_EMPTY);

        return TelegramMessage::create()
            ->to($notifiable->telegram_user_id)
            ->content($content);
    }
}
