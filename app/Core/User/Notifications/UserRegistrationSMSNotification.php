<?php

namespace App\Core\User\Notifications;

use App\Core\Notification\Channels\KavenegarChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class UserRegistrationSMSNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $mobile, public string $password)
    {
    }

    public function via($notifiable)
    {
        return [KavenegarChannel::class];
    }

    public function toSms($notifiable)
    {
        return [
            'type' => 'message',
            'to' => [$notifiable->mobile],
            'message' => sprintf("شما با شماره موبایل %s و رمز عبور %s ثبت نام شده اید", $this->mobile, $this->password),
        ];
    }
}
