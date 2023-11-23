<?php

namespace App\Modules\Marketing\Campaign\DTOs;

use Carbon\Carbon;

class CampaignData
{
    private bool $isActive = false;

    public function __construct(
        public string $slug,
        public string $title,
        public string $landingUrl,
        public string $description,
        public Carbon $startsAt,
        public Carbon $endsAt,
    )
    {
    }

    public function setIsActive(?bool $isActive): self
    {
        $this->isActive = (bool)$isActive;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }
}
