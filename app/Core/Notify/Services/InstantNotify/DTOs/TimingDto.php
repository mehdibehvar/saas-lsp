<?php

namespace App\Core\Notify\Services\InstantNotify\DTOs;

use App\Core\Notify\Services\InstantNotify\TimingType;
use Carbon\Carbon;

class TimingDto
{
    private ?Carbon $sendAt = null;

    public function __construct(
        private readonly TimingType $type,
        private readonly BundleDto $bundle
    ) {
    }

    public function setSendAt(Carbon $sendAt): self
    {
        $this->sendAt = $sendAt;
        return $this;
    }

    public function getType(): TimingType
    {
        return $this->type;
    }

    public function getSendAt(): Carbon
    {
        return $this->sendAt ?? now();
    }

    public function getBundle(): BundleDto
    {
        return $this->bundle;
    }
}
