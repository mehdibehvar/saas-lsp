<?php

namespace App\Core\Notify\DTOs;

class MassNotificationData
{
    private ?RecipientSelectorDto $rejectFor = null;
    private ?NotificationTiming $timing = null;

    public function __construct(
        private readonly RecipientSelectorDto $sendTo
    ) {
    }

    public function setRejectFor(?RecipientSelectorDto $rejectFor): self
    {
        $this->rejectFor = $rejectFor;
        return $this;
    }

    public function setTiming(?NotificationTiming $timing): self
    {
        $this->timing = $timing;
        return $this;
    }

    public function getSendTo(): RecipientSelectorDto
    {
        return $this->sendTo;
    }

    public function getRejectFor(): ?RecipientSelectorDto
    {
        return $this->rejectFor;
    }

    public function getTiming(): ?NotificationTiming
    {
        return $this->timing;
    }
}
