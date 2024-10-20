<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\User\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class UserRegistrationSMSNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $mobile,
        public string $password
    ) {
    }

    public function via($notifiable)
    {
        return ['sms'];
    }

    public function toSms($notifiable)
    {
        return [
            'type'    => 'message',
            'to'      => [$notifiable->mobile],
            'message' => \sprintf('شما با شماره موبایل %s و رمز عبور %s ثبت نام شده اید', $this->mobile, $this->password),
        ];
    }
}
