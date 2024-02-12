<?php

namespace App\Core\Notify\DTOs;

class MassNotificationData
{
    public function __construct(
        private readonly SendToDto           $sendTo,
        private readonly ?RejectFor          $rejectFor = null,
        private readonly ?NotificationTiming $timing = null,
    ) {
    }

    public function getSendTo(): SendToDto
    {
        return $this->sendTo;
    }

    public function getRejectFor(): ?RejectFor
    {
        return $this->rejectFor;
    }

    public function getTiming(): ?NotificationTiming
    {
        return $this->timing;
    }
}
