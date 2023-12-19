<?php

namespace App\Core\Notify\Notifications\Contracts;

use App\Core\Notify\Contracts\SMSTemplateInterface;
use App\Core\Notify\Entities\NotificationUser;

interface SMSChannelInterface
{
    public function sendSMS(NotificationUser $user, SMSTemplateInterface $template);
}
