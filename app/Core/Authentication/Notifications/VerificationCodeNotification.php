<?php

namespace App\Core\Authentication\Notifications;

use App\Core\Authentication\Entities\TemporaryCode;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerificationCodeNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly TemporaryCode $otp, private readonly ?string $appSignature = null)
    {
    }

    public function via($notifiable)
    {
        return $this->otp->type->channel();
    }

    public function toSms($notifiable)
    {
        return [
            'type' => 'pattern',
            'to' => [$this->otp->value],
            'data' => [
                'token' => $this->otp->code,
                'token2' => $this->appSignature,
            ],
            'template-slug' => config('services.sms.pattern'),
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
