<?php

namespace App\Modules\Marketing\Campaign\Repositories;

use App\Core\ShortLink\Services\LinkStatistics\Contract\LinkStatisticsService;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Repositories\BaseRepository;

class CampaignRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'title' => 'like',
		'slug' => 'like',
		'landing_url' => 'like',
		'is_active' => 'like',
		'starts_at' => 'like',
		'ends_at' => 'like',
	];

    public function model()
    {
        return Campaign::class;
    }

    public function getShortLinks(int $campaignId)
    {
        /** @var LinkStatisticsService $linkStatisticsService */
        $linkStatisticsService = resolve(LinkStatisticsService::class);
        $shortLinks = $this->find($campaignId)->shortLinks;
        $shortLinksStatistics = $linkStatisticsService->getStatistics($shortLinks->pluck('id')->toArray())->toCollection();

        $shortLinks->map(function ($shortLink) use ($shortLinksStatistics){
            $shortLink->statistics = $shortLinksStatistics->where('short_link_id', $shortLink->id)->first()->except(['short_link_id']);
        });

        return $shortLinks;
    }
}
