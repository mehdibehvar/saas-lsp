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
            'pattern' => '',
            'to' => [$notifiable->mobile],
            'message' => "شما با شماره موبایل {$this->mobile} و رمز عبور {$this->password}‌ ثبت نام شده اید",
            'data' => [
                '%token' => '',
                '%token2' => '',
                '%token3' => '',
            ],
            'template-slug' => '',
        ];
    }
}
