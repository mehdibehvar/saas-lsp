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

namespace App\Core\Authentication\Utilities;

use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\Authentication\NotificationTemplates\EmailOTPTemplate;
use App\Core\Authentication\NotificationTemplates\SmsOTPTemplate;
use App\Core\Notify\DTOs\AnonymousNotification as AnonymousNotificationDto;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;

class OTPSender
{
    public static function send(TemporaryCode $otp, string $input, ?string $signature = null): bool
    {
        $channel = self::getChannel($otp);
        $template = self::getTemplate($otp, $signature);
        $inputs = [$channel->value => $input];
        $content = (new NotificationContent([$channel->value], 'Verification code'))
            ->setSubject('کد یکبار مصرف')
        ;
        $notifyData = (new AnonymousNotificationDto($content, $inputs))
            ->addTemplate($channel, $template)
        ;

        return AnonymousNotification::sendNow($notifyData);
    }

    private static function getTemplate(TemporaryCode $otp, ?string $signature = null): BaseNotificationTemplate
    {
        if ($otp->type->isEmail()) {
            return new EmailOTPTemplate((string)$otp->code);
        }

        return new SmsOTPTemplate((string)$otp->code, $signature);
    }

    private static function getChannel(TemporaryCode $otp): NotificationChannel
    {
        if ($otp->type->isEmail()) {
            return NotificationChannel::EMAIL;
        }

        return NotificationChannel::SMS;
    }
}
