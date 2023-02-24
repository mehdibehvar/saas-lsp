<?php

namespace App\Core\Notification\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use NotificationChannels\Telegram\TelegramMessage;
use App\Core\Notification\Entities\NotificationTemplate;
use Illuminate\Notifications\Notification;

class BusinessEventNotification extends Notification
{
    use Queueable;

    public function __construct(protected NotificationTemplate $notificationTemplate)
    {
    }

    public function via($notifiable)
    {
        return $this->notificationTemplate->channels;
    }

    public function toMail($notifiable)
    {
        $content = $this->notificationTemplate->content_mail;
        $lines = preg_split('/\n|\r/', $content, -1, PREG_SPLIT_NO_EMPTY);

        return (new MailMessage)
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject($this->notificationTemplate->title)
            ->markdown('vendor.notifications.email', [
                'level' => null,
                'introLines' => $lines,
                'outroLines' => [],
            ]);
    }

    public function toArray($notifiable)
    {
        $content = $this->notificationTemplate->content_app;

        return [
            'title' => $this->notificationTemplate->title,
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
        $content = $this->notificationTemplate->content_app;
        $content = preg_split('/\n|\r/', $content, -1, PREG_SPLIT_NO_EMPTY);

        return TelegramMessage::create()
            ->to($notifiable->telegram_user_id)
            ->content($content);
    }
}
