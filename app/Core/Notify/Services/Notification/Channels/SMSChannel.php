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
use App\Core\Notify\DTOs\AnonymousNotification;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationTemplateType;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notification\Contracts\Channels\NotificationChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\Channels\SMSChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\SMSTemplateInterface;
use App\Core\Notify\Strategies\Sms\KavenegarStrategy;
use App\Core\Notify\Strategies\Sms\SmsContext;
use App\Core\Notify\Strategies\Sms\SmsIrStrategy;

class SMSChannel implements NotificationChannelInterface, SMSChannelInterface
{
    private SmsContext $smsContext;

    public function __construct()
    {
        $provider = config('services.sms.provider');
        $strategy = match ($provider) {
            'smsir'     => new SmsIrStrategy(),
            'kavenegar' => new KavenegarStrategy(),
            default     => throw new \Exception('Strategy not found for this sms.'),
        };
        $this->smsContext = new SmsContext($strategy);
    }

    public function send(
        AnonymousNotification|NotificationUser $notification,
        BaseNotificationTemplate $template
    ): bool {
        return $this->sendSMS($notification, $template);
    }

    public function sendSMS(
        AnonymousNotification|NotificationUser $notification,
        SMSTemplateInterface $template
    ): bool {
        $mobile = $this->getMobile($notification);
        if (!CustomValidator::isMobileValid($mobile)) {
            throw new \InvalidArgumentException('The mobile entered is not valid');
        }

        return match ($template->type()) {
            NotificationTemplateType::LOCAL => $this->sendForLocalTemplate(
                $mobile,
                $template->parse(),
            ),
            NotificationTemplateType::ONLINE => $this->sendForOnlineTemplate(
                $mobile,
                $template->getIdentifier(),
                $template->getVars(),
            ),
        };
    }

    private function sendForLocalTemplate(string $mobile, string $message): bool
    {
        $this->smsContext->send($mobile, $message);

        return true;
    }

    private function sendForOnlineTemplate(string $mobile, string $identifier, array $vars): bool
    {
        $vars   = array_values($vars);
        $tokens = [];
        for ($i = 0; $i <= 4; ++$i) {
            $tokens[$i] = null;

            if (isset($vars[$i])) {
                $tokens[$i] = $this->convertSpacesToDash($vars[$i]);
            }
        }

        $this->smsContext->verify($mobile, $tokens);

        return true;
    }

    private function convertSpacesToDash(array|int|string $text): string
    {
        if (\is_int($text)) {
            return (string) $text;
        }

        return (string) str_replace(' ', '-', $text);
    }

    private function getMobile(
        AnonymousNotification|NotificationUser $notification
    ): string {
        if ($notification instanceof AnonymousNotification) {
            return $notification->getMobile();
        }

        return null === $notification->user ? $notification->mobile : $notification->user->mobile;
    }
}
