<?php

namespace App\Modules\Marketing\Campaign\DTOs;

use Carbon\Carbon;

class CampaignData
{
    public bool $isActive = false;

    public function __construct(
        public string $slug,
        public string $title,
        public string $landingUrl,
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
}
