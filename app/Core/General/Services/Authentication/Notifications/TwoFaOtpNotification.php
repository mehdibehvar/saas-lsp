<?php

namespace App\Core\General\Services\Authentication\Notifications;

use App\Core\Notification\Channels\KavenegarChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TwoFaOtpNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(private string $otp)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [KavenegarChannel::class];
    }

    public function toSms($notifiable)
    {
        return [
            'pattern' => '',
            'to' => [$notifiable->mobile],
            'message' => '',
            'data' => [
                '%token' => $this->otp,
                '%token2' => '',
                '%token3' => '',
            ],
            'template-slug' => 'verification-code',
        ];
    }
}
