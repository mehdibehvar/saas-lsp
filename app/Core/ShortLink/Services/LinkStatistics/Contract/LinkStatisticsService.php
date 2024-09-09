<?php

namespace App\Core\ShortLink\Services\LinkStatistics\Contract;

use App\Core\ShortLink\Services\LinkStatistics\DTO\ShortLinkStatisticsCollectionDTO;

interface LinkStatisticsService
{
    public function getCampaignStatistics(int $campaignId): ShortLinkStatisticsCollectionDTO;
}
