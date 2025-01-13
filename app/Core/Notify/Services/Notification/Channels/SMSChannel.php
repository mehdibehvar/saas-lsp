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
use App\Core\Notify\Enums\NotificationTemplateType;
use App\Core\Notify\Services\Notification\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notification\Contracts\Channels\NotificationChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\Channels\SMSChannelInterface;
use App\Core\Notify\Services\Notification\Contracts\SMSTemplateInterface;
use App\Core\Notify\Services\SmsServiceProvider\SmsServiceProvider;
use App\Core\Notify\Utilities\Recipient;

class SMSChannel implements NotificationChannelInterface, SMSChannelInterface
{
    private SmsServiceProvider $smsContext;

    public function __construct()
    {
        $this->smsContext = resolve(SmsServiceProvider::class);
    }

    public function send(
        NotificationRecipient|NotificationRecipientDto $notification,
        BaseNotificationTemplate $template
    ): bool {
        $template->setRecipientData(
            Recipient::getRecipientData($notification)
        );

        return $this->sendSMS($notification, $template);
    }

    public function sendSMS(
        NotificationRecipient|NotificationRecipientDto $notification,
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
        $vars               = array_values($vars);
        $tokens             = [];
        $limitVariableCount = config('services.sms.variable_number_limit.maximum');
        for ($i = 0; $i <= ($limitVariableCount - 1); ++$i) {
            $tokens[$i] = null;

            if (isset($vars[$i])) {
                $tokens[$i] = $this->convertSpacesToDash($vars[$i]);
            }
        }

        $this->smsContext->verify($mobile, $tokens, $identifier);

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
        NotificationRecipient|NotificationRecipientDto $notification
    ): string {
        if ($notification instanceof NotificationRecipientDto) {
            return $notification->getMobile();
        }

        return null !== $notification->mobile ? $notification->mobile : ($notification->user->mobile ?? '');
    }
}
