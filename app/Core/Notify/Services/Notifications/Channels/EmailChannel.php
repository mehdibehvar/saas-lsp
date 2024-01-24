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

namespace App\Core\Notify\Services\Notifications\Channels;

use App\Core\General\Utilities\CustomValidator;
use App\Core\Notify\DTOs\AnonymousNotificationDto;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Services\Notifications\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notifications\Contracts\Channels\EmailChannelInterface;
use App\Core\Notify\Services\Notifications\Contracts\Channels\NotificationChannelInterface;
use App\Core\Notify\Services\Notifications\Contracts\EmailTemplateAbstract;
use Illuminate\Support\Facades\Mail;

class EmailChannel implements NotificationChannelInterface, EmailChannelInterface
{
    /**
     * @throws \Exception
     */
    public function send(
        AnonymousNotificationDto|NotificationUser $notification,
        BaseNotificationTemplate $template
    ): bool {
        if ($notification instanceof NotificationUser) {
            return $this->sendEmail($notification->user->email, $template);
        }
        $email = $notification->getInput();
        if (!CustomValidator::isEmailValid($email)) {
            throw new \InvalidArgumentException('The email entered is not valid');
        }

        return $this->sendEmail($email, $template);
    }

    public function sendEmail(string $email, EmailTemplateAbstract $template): bool
    {
        $mailable = new Mailable($template);
        Mail::to($email)->send($mailable);

        return true;
    }
}
