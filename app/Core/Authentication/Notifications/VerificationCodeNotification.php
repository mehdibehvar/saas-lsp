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

    public function __construct(private readonly TemporaryCode $otp)
    {
    }

    public function via($notifiable)
    {
        return $this->otp->type->channel();
    }

    public function toSms($notifiable)
    {
        return [
            'pattern' => '',
            'to' => [$this->otp->value],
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
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Verification code')
            ->line('Otp notification')
            ->line("<p>code: <strong>{$this->otp->code}</strong></p>");
    }
}
