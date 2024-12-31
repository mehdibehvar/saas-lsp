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
use App\Core\General\Services\BusinessEvent\EventVariableUtility;
use App\Core\Notify\DTOs\NotifyContent;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\Notification;
use Illuminate\Http\Request;

class NotifyContentMapper
{
    public static function fromRequest(array|Request $request): NotifyContent
    {
        $request = $request instanceof Request ? $request : new Request($request);

        return (new NotifyContent($request->get('channels'), $request->get('title')))
            ->setSubject($request->get('payload')['mail_title'] ?? null)
            ->setMailTheme($request->get('payload')['mail_theme'] ?? null)
            ->setMailContent($request->get('content_mail'))
            ->setSmsContent($request->get('content_sms'))
            ->setAppContent($request->get('content_app'))
            ->setTelegramContent($request->get('content_telegram'))
        ;
    }

    public static function fromEventNotifyConfig(
        EventNotifyConfig $eventNotifyConfig,
        BusinessEvent $event
    ): NotifyContent {
        return (new NotifyContent($eventNotifyConfig->channels_value, $eventNotifyConfig->title))
            ->setSubject(EventVariableUtility::applyVariables($event, $eventNotifyConfig->mail_title))
            ->setMailTheme(EventVariableUtility::applyVariables($event, $eventNotifyConfig->mail_theme))
            ->setMailContent(EventVariableUtility::applyVariables($event, $eventNotifyConfig->email_content))
            ->setSmsContent(EventVariableUtility::applyVariables($event, $eventNotifyConfig->sms_content))
            ->setAppContent(EventVariableUtility::applyVariables($event, $eventNotifyConfig->app_content))
            ->setTelegramContent(
                EventVariableUtility::applyVariables($event, $eventNotifyConfig->telegram_content)
            )
            ;
    }

    public static function fromNotification(
        Notification $notification,
        BusinessEvent $event
    ): NotifyContent {
        return (new NotifyContent($notification->channels, $notification->title))
            ->setSubject(EventVariableUtility::applyVariables($event, $notification->subject))
            ->setMailTheme(EventVariableUtility::applyVariables($event, $notification->mail_theme))
            ->setMailContent(EventVariableUtility::applyVariables($event, $notification->email_content))
            ->setSmsContent(EventVariableUtility::applyVariables($event, $notification->sms_content))
            ->setAppContent(EventVariableUtility::applyVariables($event, $notification->app_content))
            ->setTelegramContent(
                EventVariableUtility::applyVariables($event, $notification->telegram_content)
            )
        ;
    }
}
