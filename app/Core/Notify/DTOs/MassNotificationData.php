<?php

namespace App\Core\Notify\DTOs;

class MassNotificationData
{
    private ?RejectFor $rejectFor = null;
    private ?NotificationTiming $timing = null;

    public function __construct(
        private readonly SendToDto $sendTo
    ) {
    }

    public function setRejectFor(?RejectFor $rejectFor): self
    {
        $this->rejectFor = $rejectFor;
        return $this;
    }

    public function setTiming(?NotificationTiming $timing): self
    {
        $this->timing = $timing;
        return $this;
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
