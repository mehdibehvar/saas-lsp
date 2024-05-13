<?php

declare(strict_types=1);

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
use InvalidArgumentException;
use Kavenegar\Laravel\Facade as Kavenegar;

class SMSChannel implements NotificationChannelInterface, SMSChannelInterface
{
    private int|string $sender;

    public function __construct()
    {
        $this->sender = config('kavenegar.general_sender_number');
    }

    public function send(
        NotificationRecipientDto|NotificationRecipient $notification,
        BaseNotificationTemplate                       $template
    ): bool {
        $template->setRecipientData($notification->getAllRecipientData());

        return $this->sendSMS($notification, $template);
    }

    public function sendSMS(
        NotificationRecipientDto|NotificationRecipient $notification,
        SMSTemplateInterface                           $template
    ): bool {
        $mobile = $this->getMobile($notification);
        if (! CustomValidator::isMobileValid($mobile)) {
            throw new InvalidArgumentException('The mobile entered is not valid');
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
        Kavenegar::send($this->sender, $mobile, $message);

        return true;
    }

    private function sendForOnlineTemplate(string $mobile, string $identifier, array $vars): bool
    {
        $vars = array_values($vars);
        $tokens = [];
        for ($i = 0; $i <= 4; $i++) {
            $tokens[$i] = null;

            if (isset($vars[$i])) {
                $tokens[$i] = $this->convertSpacesToDash($vars[$i]);
            }
        }

        Kavenegar::VerifyLookup(
            $mobile,
            $tokens[0],
            $tokens[1],
            $tokens[2],
            $identifier,
            null,
            $tokens[3],
            $tokens[4]
        );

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
        NotificationRecipientDto|NotificationRecipient $notification
    ): string {
        if ($notification instanceof NotificationRecipientDto) {
            return $notification->getMobile();
        }

        return $notification->mobile !== null ? $notification->mobile : ($notification->user->mobile ?? '');
    }
}
