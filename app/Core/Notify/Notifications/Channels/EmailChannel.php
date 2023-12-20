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

namespace App\Core\Notify\Notifications\Channels;

use App\Core\Notify\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Contracts\EmailTemplateAbstract;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Notifications\Contracts\EmailChannelInterface;
use App\Core\Notify\Notifications\Contracts\NotificationChannelInterface;
use App\Core\Notify\Services\NotificationTemplateService\NotificationMailable;
use App\Core\User\Entities\User;
use Illuminate\Support\Facades\Mail;

class EmailChannel implements NotificationChannelInterface, EmailChannelInterface
{
    /**
     * @throws \Exception
     */
    public function send(NotificationUser $notification, BaseNotificationTemplate $template): bool
    {
        return $this->sendEmail($notification->user, $template);
    }

    public function sendEmail(User $user, EmailTemplateAbstract $template): bool
    {
        $mailable = new NotificationMailable($template);
        Mail::to($user->email)->send($mailable);

        return true;
    }
}
