<?php

namespace App\Core\Notify\Notifications\Contracts;

use App\Core\Notify\Contracts\TelegramTemplateInterface;
use App\Core\User\Entities\User;

interface TelegramChannelInterface
{
    public function sendTelegram(User $user, TelegramTemplateInterface $template);
}
