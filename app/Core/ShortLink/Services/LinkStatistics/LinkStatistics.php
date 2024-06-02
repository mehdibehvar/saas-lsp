<?php

namespace App\Core\ShortLink\Services\LinkStatistics;

use App\Core\ShortLink\Repositories\ShortLinkRepository;
use App\Core\ShortLink\Services\LinkShortener\LinkShortenerManager;
use App\Core\ShortLink\Services\LinkStatistics\Contract\LinkStatisticsService;
use App\Core\ShortLink\Services\LinkStatistics\DTO\ShortLinkStatisticsCollectionDTO;
use App\Core\ShortLink\Services\LinkStatistics\DTO\ShortLinkStatisticsDTO;
use App\Modules\Marketing\Campaign\Repositories\CampaignRepository;

class LinkStatistics implements LinkStatisticsService
{
    public function __construct(
        private readonly LinkShortenerManager $manager,
        private readonly ShortLinkRepository $shortLinkRepository,
        private readonly CampaignRepository $campaignRepository
    )
    {
    }

    public function getCampaignStatistics(int $campaignId): ShortLinkStatisticsCollectionDTO
    {
        $campaign = $this->campaignRepository->find($campaignId);
        $shortLinks = $campaign->shortLinks;
        $shortLinksSources = $shortLinks->pluck('source')->unique();
        $clicks = $this->manager->getClicks(
            $shortLinks->pluck('provider_id')->toArray(),
            config('shortLink.timeout_for_click_statistics')
        );
        $otherStatistics = $this->getCampaignShortLinkOtherSourcesStatistics($shortLinksSources, $campaign);

        return new ShortLinkStatisticsCollectionDTO(
            ...$shortLinks->map(function ($shortLink) use ($clicks) {
                return $this->getCampaignShortLinkStatistics($shortLink, $clicks);
            })->push($otherStatistics)
        );
    }

    private function getCampaignShortLinkStatistics($shortLink, $clicks): ShortLinkStatisticsDTO
    {
        $entity = $shortLink->entity;
        $utmLogs = $entity->utmLogs
            ->where('source', '=', $shortLink->source->value);

        return new ShortLinkStatisticsDTO(
            user: $utmLogs->where('entity_type', '=', 'users')->count(),
            salesFlowCarts: $utmLogs->where('entity_type', '=', 'salesflow_carts')->count(),
            lmsEnrollments: $utmLogs->where('entity_type', '=', 'lms_enrollments')->count(),
            salesFlowPayments: $utmLogs->where('entity_type', '=', 'salesflow_payments')->count(),
            coreComments: $utmLogs->where('entity_type', '=', 'core_comments')->count(),
            bpmsTasks: $utmLogs->where('entity_type', '=', 'bpms_tasks')->count(),
            clicks: $clicks[$shortLink->provider_id] ?? 0,
            shortLinkId: $shortLink->id
        );
    }

    private function getCampaignShortLinkOtherSourcesStatistics($shortLinksSources, $campaign): ShortLinkStatisticsDTO
    {
        $utmLogs = $campaign->utmLogs
            ->whereNotIn('source', $shortLinksSources);

        return new ShortLinkStatisticsDTO(
            user: $utmLogs->where('entity_type', '=', 'users')->count(),
            salesFlowCarts: $utmLogs->where('entity_type', '=', 'salesflow_carts')->count(),
            lmsEnrollments: $utmLogs->where('entity_type', '=', 'lms_enrollments')->count(),
            salesFlowPayments: $utmLogs->where('entity_type', '=', 'salesflow_payments')->count(),
            coreComments: $utmLogs->where('entity_type', '=', 'core_comments')->count(),
            bpmsTasks: $utmLogs->where('entity_type', '=', 'bpms_tasks')->count(),
        );
    }

    private function getShortLinks(array $shortLinkIds)
    {
        return $this->shortLinkRepository->findWhereIn('id', $shortLinkIds);
    }
}
