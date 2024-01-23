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

use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationTemplateType;
use App\Core\Notify\Services\Notifications\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Services\Notifications\Contracts\Channels\NotificationChannelInterface;
use App\Core\Notify\Services\Notifications\Contracts\Channels\SMSChannelInterface;
use App\Core\Notify\Services\Notifications\Contracts\SMSTemplateInterface;
use Kavenegar\Laravel\Facade as Kavenegar;

class SMSChannel implements NotificationChannelInterface, SMSChannelInterface
{
    private int|string $sender;

    public function __construct()
    {
        $this->sender = config('kavenegar.general_sender_number');
    }

    /**
     * @throws \Exception
     */
    public function send(NotificationUser $notification, BaseNotificationTemplate $template): mixed
    {
        return $this->sendSMS($notification, $template);
    }

    public function sendSMS(NotificationUser $notification, SMSTemplateInterface $template): bool
    {
        $notification->load(['notification']);
        $template->setUser($notification->user);

        $notification->refresh();

        return match ($notification->notification->template->type) {
            NotificationTemplateType::LOCAL  => $this->sendForLocalTemplate($notification, $template->parse()),
            NotificationTemplateType::ONLINE => $this->sendForOnlineTemplate(
                $notification,
                $template->getIdentifier(),
                $template->getVars()
            ),
        };
    }

    private function sendForLocalTemplate(NotificationUser $userNotification, string $message): bool
    {
        Kavenegar::send($this->sender, $userNotification->user->mobile, $message);

        return true;
    }

    private function sendForOnlineTemplate(NotificationUser $userNotification, string $identifier, array $vars): bool
    {
        $vars   = array_values($vars);
        $tokens = [];
        for ($i = 0; $i <= 4; ++$i) {
            $tokens[$i] = null;

            if (isset($vars[$i])) {
                $tokens[$i] = $this->convertSpacesToDash($vars[$i]);
            }
        }

        Kavenegar::VerifyLookup(
            $userNotification->user->mobile,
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
}
