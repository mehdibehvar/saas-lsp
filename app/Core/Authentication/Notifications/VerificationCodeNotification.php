<?php

namespace App\Core\Authentication\Notifications;

use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\Notification\Channels\KavenegarChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerificationCodeNotification extends Notification
{
    use Queueable;

    public function __construct(private TemporaryCode $otp)
    {
    }

    public function via($notifiable)
    {
        return array_keys($notifiable->routes)[0];
    }

    public function toSms($notifiable)
    {
        return [
            'pattern' => '',
            'to' => [array_values($notifiable->routes)[0]],
            'message' => '',
            'data' => [
                '%token' => $this->otp->code,
                '%token2' => '',
                '%token3' => '',
            ],
            'template-slug' => 'verification-code',
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->line('Otp notification')
            ->line('code: ' . $this->otp->code);
    }
}
