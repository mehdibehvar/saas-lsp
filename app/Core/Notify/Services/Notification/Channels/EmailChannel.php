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

namespace App\Core\Notify\Services\Notification\Channels;

use App\Core\General\Utilities\CustomValidator;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Entities\NotificationRecipient;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notification\Contracts\Channels\EmailChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\Channels\NotificationChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\EmailTemplateAbstract;
use App\Core\Notify\Utilities\Recipient;
use Illuminate\Support\Facades\Mail;

class EmailChannel implements NotificationChannelInterface, EmailChannelInterface
{
    /**
     * @throws \Exception
     */
    public function send(
        NotificationRecipient|NotificationRecipientDto $notification,
        BaseNotificationTemplate $template
    ): bool {
        $template->setRecipientData(
            Recipient::getRecipientData($notification)
        );
        if ($notification instanceof NotificationRecipient) {
            $email = null !== $notification->email ? $notification->email : $notification->user->email;

            return $this->sendEmail(
                $email,
                $template,
                $notification->recipient_data['full_name'] ?? ($notification->user->full_name ?? '')
            );
        }

        $email = $notification->getEmail();
        if (!CustomValidator::isEmailValid($email)) {
            throw new \InvalidArgumentException('The email entered is not valid');
        }

        return $this->sendEmail($email, $template);
    }

    public function sendEmail(string $email, EmailTemplateAbstract $template, string $recipientName = ''): bool
    {
        $mailable = new Mailable($template);
        Mail::to([[
            'name'  => $recipientName,
            'email' => $email,
        ]])->send($mailable);

        return true;
    }
}
