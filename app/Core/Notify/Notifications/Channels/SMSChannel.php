<?php

namespace App\Core\Notify\Notifications\Channels;

use Kavenegar\Laravel\Facade as Kavenegar;
use App\Core\Notify\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Contracts\SMSTemplateInterface;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Enums\NotificationTemplateType;
use App\Core\Notify\Notifications\Contracts\NotificationChannelInterface;
use App\Core\Notify\Notifications\Contracts\SMSChannelInterface;

class SMSChannel implements NotificationChannelInterface, SMSChannelInterface
{
    private string|int $sender;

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
            NotificationTemplateType::LOCAL => $this->sendForLocalTemplate($notification, $template->parse()),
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
        if (false === array_is_list($vars)) {
            $vars = array_values($vars);
        }

        $token = isset($vars[0]) ? $this->convertSpacesToDash($vars[0]) : null;
        $token2 = isset($vars[1]) ? $this->convertSpacesToDash($vars[1]) : null;
        $token3 = isset($vars[2]) ? $this->convertSpacesToDash($vars[2]) : null;
        $token10 = isset($vars[3]) ? $this->convertSpacesToDash($vars[3]) : null;
        $token20 = isset($vars[4]) ? $this->convertSpacesToDash($vars[4]) : null;

        Kavenegar::VerifyLookup(
            $userNotification->user->mobile,
            $token,
            $token2,
            $token3,
            $identifier,
            null,
            $token10,
            $token20
        );

        return true;
    }

    private function convertSpacesToDash(string|int|array $text): string
    {
        if (is_integer($text)) {
            return (string) $text;
        }

        return (string)str_replace(' ', '-', $text);
    }
}
