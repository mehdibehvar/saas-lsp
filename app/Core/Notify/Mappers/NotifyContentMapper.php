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
use App\Core\General\Services\BusinessEvent\MessageVariableInjector;
use App\Core\Notify\DTOs\EventNotifyConfigDTO;
use App\Core\Notify\DTOs\NotifyContent;
use App\Core\Notify\Entities\EventNotifyConfig;
use App\Core\Notify\Entities\Notification;
use Illuminate\Http\Request;

class NotifyContentMapper
{
    public static function fromRequest(Request $request): NotifyContent
    {
        return (new NotifyContent($request->get('channels'), $request->get('title')))
            ->setSubject($request->get('payload')['mail_title'] ?? null)
            ->setMailTheme($request->get('payload')['mail_theme'] ?? null)
            ->setMailContent($request->get('content_mail'))
            ->setSmsContent($request->get('content_sms'))
            ->setAppContent($request->get('content_app'))
            ->setTelegramContent($request->get('content_telegram'))
        ;
    }

    public static function fromEventNotifyConfigDTO(EventNotifyConfigDTO $configData): NotifyContent
    {
        return (new NotifyContent($configData->channels, $configData->title))
            ->setSubject($configData->payload['mail_title'] ?? null)
            ->setMailTheme($configData->payload['mail_theme'] ?? null)
            ->setMailContent($configData->contentMail)
            ->setSmsContent($configData->contentSms)
            ->setAppContent($configData->contentApp)
            ->setTelegramContent($configData->contentTelegram)
        ;
    }

    public static function fromEventNotifyConfig(
        EventNotifyConfig $eventNotifyConfig,
        BusinessEvent $event
    ): NotifyContent {
        return (new NotifyContent($eventNotifyConfig->channels_value, $eventNotifyConfig->title))
            ->setSubject(MessageVariableInjector::injectVariables($event, $eventNotifyConfig->mail_title))
            ->setMailTheme(MessageVariableInjector::injectVariables($event, $eventNotifyConfig->mail_theme))
            ->setMailContent(MessageVariableInjector::injectVariables($event, $eventNotifyConfig->email_content))
            ->setSmsContent(MessageVariableInjector::injectVariables($event, $eventNotifyConfig->sms_content))
            ->setAppContent(MessageVariableInjector::injectVariables($event, $eventNotifyConfig->app_content))
            ->setTelegramContent(
                MessageVariableInjector::injectVariables($event, $eventNotifyConfig->telegram_content)
            )
        ;
    }

    public static function fromNotification(
        Notification $notification,
        BusinessEvent $event
    ): NotifyContent {
        return (new NotifyContent($notification->channels, $notification->title))
            ->setSubject(MessageVariableInjector::injectVariables($event, $notification->subject))
            ->setMailTheme(MessageVariableInjector::injectVariables($event, $notification->mail_theme))
            ->setMailContent(MessageVariableInjector::injectVariables($event, $notification->email_content))
            ->setSmsContent(MessageVariableInjector::injectVariables($event, $notification->sms_content))
            ->setAppContent(MessageVariableInjector::injectVariables($event, $notification->app_content))
            ->setTelegramContent(
                MessageVariableInjector::injectVariables($event, $notification->telegram_content)
            );
    }
}
