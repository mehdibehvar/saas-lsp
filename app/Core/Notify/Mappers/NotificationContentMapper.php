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

namespace App\Core\Notify\Mappers;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\Entities\Notification;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use Illuminate\Http\Request;

class NotificationContentMapper
{
    public static function requestMap(array|Request $request): NotificationContent
    {
        $request = $request instanceof Request ? $request : new Request($request);

        return (new NotificationContent($request->get('channels'), $request->get('title')))
            ->setSubject($request->get('payload')['mail_title'] ?? null)
            ->setMailTheme($request->get('payload')['mail_theme'] ?? null)
            ->setMailContent($request->get('content_mail'))
            ->setSmsContent($request->get('content_sms'))
            ->setAppContent($request->get('content_app'))
            ->setTelegramContent($request->get('content_telegram'))
        ;
    }

    public static function DTOMap(
        Notification $notification,
        BusinessEvent $event
    ): NotificationContent {
        return (new NotificationContent($notification->channels, $notification->title))
            ->setSubject(BusinessEventUtil::applyCustomVariables($event, $notification->subject))
            ->setMailTheme(BusinessEventUtil::applyCustomVariables($event, $notification->mail_theme))
            ->setMailContent(BusinessEventUtil::applyCustomVariables($event, $notification->email_content))
            ->setSmsContent(BusinessEventUtil::applyCustomVariables($event, $notification->sms_content))
            ->setAppContent(BusinessEventUtil::applyCustomVariables($event, $notification->app_content))
            ->setTelegramContent(
                BusinessEventUtil::applyCustomVariables($event, $notification->telegram_content)
            )
            ->setNotificationId($notification->id)
        ;
    }
}
