<?php

namespace App\Modules\Marketing\Campaign\Repositories;

use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\ShortLink\Services\LinkStatistics\Contract\LinkStatisticsService;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Repositories\BaseRepository;
use Illuminate\Support\Collection;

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
        $shortLinksStatistics = $linkStatisticsService->getCampaignStatistics($campaignId)->toCollection();

        /** @var Collection $shortLinksData */
        $shortLinksData = $shortLinks->each(function ($shortLink) use ($shortLinksStatistics) {
            $shortLink->source_icon_style = $shortLink->source?->getIconStyle();
            $shortLink->source_icon = $shortLink->source?->getIconClass();
            $shortLink->statistics = $shortLinksStatistics->where('short_link_id', $shortLink->id)->first()->except(['short_link_id'])->toArray();
        })
            ->map(function ($shortLink) {
                return $this->prepareShortLink($shortLink->toArray());
            });

        $otherShortLinks['source'] = 'Others';
        $otherShortLinks['source_icon_style'] = ShortLinkSource::App->getIconStyle();
        $otherShortLinks['source_icon'] = ShortLinkSource::App->getIconClass();
        $otherShortLinks['id'] = null;
        $otherShortLinks['short_url'] = 'Other links';
        $otherShortLinks['url'] = null;
        $otherShortLinks['statistics'] = $shortLinksStatistics->where('short_link_id', null)->first()->except(['short_link_id'])->toArray();
        $otherShortLinksData = $this->prepareShortLink($otherShortLinks);
        $shortLinksData->add($otherShortLinksData);

        return $shortLinksData;
    }

    private function prepareShortLink(array $data): array
    {
        $result = [];
        $result['source'] = [
            'name' => $data['source'],
            'icon' => $data['source_icon'],
            'icon_style' => $data['source_icon_style'],
        ];
        $result['statistics'] = $data['statistics'];
        $result['id'] = $data['id'];
        $result['short_url'] = $data['short_url'];
        $result['url'] = $data['url'];
        return $result;
    }
}
