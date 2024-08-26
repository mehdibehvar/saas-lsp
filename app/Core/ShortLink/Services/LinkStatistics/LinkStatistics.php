<?php

namespace App\Core\ShortLink\Services\LinkStatistics;

use App\Core\BPMS\Entities\Task;
use App\Core\Comment\Entities\Comment;
use App\Core\ShortLink\Repositories\ShortLinkRepository;
use App\Core\ShortLink\Services\LinkShortener\LinkShortenerManager;
use App\Core\ShortLink\Services\LinkStatistics\Contract\LinkStatisticsService;
use App\Core\ShortLink\Services\LinkStatistics\DTO\ShortLinkStatisticsCollectionDTO;
use App\Core\ShortLink\Services\LinkStatistics\DTO\ShortLinkStatisticsDTO;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\Marketing\Campaign\Repositories\CampaignRepository;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Entities\Payment;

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
            user: $utmLogs->where('entity_type', '=', (new User())->getTable())->count(),
            salesFlowCarts: $utmLogs->where('entity_type', '=', (new Cart())->getTable())->count(),
            lmsEnrollments: $utmLogs->where('entity_type', '=', (new Enrollment())->getTable())->count(),
            salesFlowPayments: $utmLogs->where('entity_type', '=', (new Payment())->getTable())->count(),
            coreComments: $utmLogs->where('entity_type', '=', (new Comment())->getTable())->count(),
            bpmsTasks: $utmLogs->where('entity_type', '=', (new Task())->getTable())->count(),
            clicks: $clicks[$shortLink->provider_id] ?? 0,
            shortLinkId: $shortLink->id
        );
    }

    private function getCampaignShortLinkOtherSourcesStatistics($shortLinksSources, $campaign): ShortLinkStatisticsDTO
    {
        $utmLogs = $campaign->utmLogs
            ->whereNotIn('source', $shortLinksSources->pluck('value')->toArray());

        return new ShortLinkStatisticsDTO(
            user: $utmLogs->where('entity_type', '=', (new User())->getTable())->count(),
            salesFlowCarts: $utmLogs->where('entity_type', '=', (new Cart())->getTable())->count(),
            lmsEnrollments: $utmLogs->where('entity_type', '=', (new Enrollment())->getTable())->count(),
            salesFlowPayments: $utmLogs->where('entity_type', '=', (new Payment())->getTable())->count(),
            coreComments: $utmLogs->where('entity_type', '=', (new Comment())->getTable())->count(),
            bpmsTasks: $utmLogs->where('entity_type', '=', (new Task())->getTable())->count(),
        );
    }

    private function getShortLinks(array $shortLinkIds)
    {
        return $this->shortLinkRepository->findWhereIn('id', $shortLinkIds);
    }
}
