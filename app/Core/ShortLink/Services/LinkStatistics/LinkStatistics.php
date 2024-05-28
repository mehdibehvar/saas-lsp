<?php

namespace App\Core\ShortLink\Services\LinkStatistics;

use App\Core\ShortLink\Repositories\ShortLinkRepository;
use App\Core\ShortLink\Services\LinkShortener\LinkShortenerManager;
use App\Core\ShortLink\Services\LinkStatistics\Contract\LinkStatisticsService;
use App\Core\ShortLink\Services\LinkStatistics\DTO\ShortLinkStatisticsCollectionDTO;
use App\Core\ShortLink\Services\LinkStatistics\DTO\ShortLinkStatisticsDTO;

class LinkStatistics implements LinkStatisticsService
{
    public function __construct(
        private readonly LinkShortenerManager $manager,
        private readonly ShortLinkRepository $shortLinkRepository
    )
    {
    }

    public function getStatistics(array $shortLinkIds): ShortLinkStatisticsCollectionDTO
    {
        $shortLinks = $this->getShortLink($shortLinkIds);
        $clicks = $this->manager->getClicks(
            $shortLinks->pluck('provider_id')->toArray(),
            config('shortLink.timeout_for_click_statistics')
        );

        return new ShortLinkStatisticsCollectionDTO(
            ...$shortLinks->map(function ($shortLink) use ($clicks) {
                return $this->getShortLinkStatistics($shortLink, $clicks);
            })
        );
    }

    private function getShortLinkStatistics($shortLink, $clicks): ShortLinkStatisticsDTO
    {
        $entity = $shortLink->entity;
        $utmLogs = $entity->utmLogs
            ->where('source', '=', $shortLink->source->value);

        return new ShortLinkStatisticsDTO(
            shortLinkId: $shortLink->id,
            clicks: $clicks[$shortLink->provider_id] ?? 0,
            user: $utmLogs->where('entity_type', '=', 'users')->count(),
            salesFlowCarts: $utmLogs->where('entity_type', '=', 'salesflow_carts')->count(),
            lmsEnrollments: $utmLogs->where('entity_type', '=', 'lms_enrollments')->count(),
            salesFlowPayments: $utmLogs->where('entity_type', '=', 'salesflow_payments')->count(),
            coreComments: $utmLogs->where('entity_type', '=', 'core_comments')->count(),
            bpmsTasks: $utmLogs->where('entity_type', '=', 'bpms_tasks')->count()
        );
    }

    private function getShortLink(array $shortLinkIds)
    {
        return $this->shortLinkRepository->findWhereIn('id', $shortLinkIds);
    }
}
