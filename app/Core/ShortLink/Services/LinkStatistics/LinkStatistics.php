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
        private readonly ShortLinkRepository  $shortLinkRepository,
        private readonly CampaignRepository   $campaignRepository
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
        $utmLogs = $entity->utmLogs()
            ->where('source', '=', $shortLink->source->value)
            ->selectRaw('
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as user_count,
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as sales_flow_carts_count,
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as lms_enrollments_count,
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as sales_flow_payments_count,
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as core_comments_count,
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as bpms_tasks_count
            ', [
                (new User())->getTable(),
                (new Cart())->getTable(),
                (new Enrollment())->getTable(),
                (new Payment())->getTable(),
                (new Comment())->getTable(),
                (new Task())->getTable()
            ])
            ->first();


        return new ShortLinkStatisticsDTO(
            user: $utmLogs?->user_count ?? 0,
            salesFlowCarts: $utmLogs?->sales_flow_carts_count ?? 0,
            lmsEnrollments: $utmLogs?->lms_enrollments_count ?? 0,
            salesFlowPayments: $utmLogs?->sales_flow_payments_count ?? 0,
            coreComments: $utmLogs?->core_comments_count ?? 0,
            bpmsTasks: $utmLogs?->bpms_tasks_count ?? 0,
            clicks: $clicks[$shortLink->provider_id] ?? 0,
            shortLinkId: $shortLink->id
        );
    }

    private function getCampaignShortLinkOtherSourcesStatistics($shortLinksSources, $campaign): ShortLinkStatisticsDTO
    {
        $utmLogs = $campaign->utmLogs()
            ->whereNotIn('source', $shortLinksSources->pluck('value')->toArray())
            ->selectRaw('
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as user_count,
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as sales_flow_carts_count,
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as lms_enrollments_count,
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as sales_flow_payments_count,
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as core_comments_count,
                COUNT(CASE WHEN entity_type = ? THEN 1 END) as bpms_tasks_count
            ', [
                (new User())->getTable(),
                (new Cart())->getTable(),
                (new Enrollment())->getTable(),
                (new Payment())->getTable(),
                (new Comment())->getTable(),
                (new Task())->getTable()
            ])
            ->first();

        return new ShortLinkStatisticsDTO(
            user: $utmLogs?->user_count ?? 0,
            salesFlowCarts: $utmLogs?->sales_flow_carts_count ?? 0,
            lmsEnrollments: $utmLogs?->lms_enrollments_count ?? 0,
            salesFlowPayments: $utmLogs?->sales_flow_payments_count ?? 0,
            coreComments: $utmLogs?->core_comments_count ?? 0,
            bpmsTasks: $utmLogs?->bpms_tasks_count ?? 0
        );
    }

    private function getShortLinks(array $shortLinkIds)
    {
        return $this->shortLinkRepository->findWhereIn('id', $shortLinkIds);
    }
}
