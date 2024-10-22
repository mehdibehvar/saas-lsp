<?php

namespace App\Core\Notify\Contracts;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notify\DTOs\NotificationContent;

interface NotificationChannelInterface
{
    public function canSend(array $inputs, array $channels): bool;
    public function setContent(NotificationContent $content, BusinessEvent $event, $notification): void;
}
