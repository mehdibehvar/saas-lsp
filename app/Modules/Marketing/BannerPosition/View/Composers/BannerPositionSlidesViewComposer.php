<?php

declare(strict_types=1);

namespace App\Modules\Marketing\BannerPosition\View\Composers;

use App\Services\FilterBuilderService;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use InvalidArgumentException;

class BannerPositionSlidesViewComposer
{
    public function compose(View $view): void
    {
        $bannerPosition = $view->getData()['data']['BannerPositionShowData']->result;

        if ($bannerPosition === null) {
            throw new InvalidArgumentException('Banner position not found.');
        }

        $view->with([
            'bannerStatusUrls' => $this->generateBannerUrls($bannerPosition->id),
            'bannerPosition' => $view->getData()['data']['BannerPositionShowData']->result,
            'formatStartFaDate' => fn ($startAsJalaliDate) => "{$startAsJalaliDate->day} {$startAsJalaliDate->month_name}",
        ]);
    }

    private function generateBannerUrls(int $bannerPositionId): Collection
    {
        return collect([
            'active' => $this->createFilteredUrl($bannerPositionId, true),
            'inactive' => $this->createFilteredUrl($bannerPositionId, false),
        ]);
    }

    private function createFilteredUrl(int $bannerPositionId, bool $isActive = null): string
    {
        $filterBuilder = new FilterBuilderService(
            baseUrl: safe_route(
                name: 'marketing.banner-position.banner.list',
                parameters: [
                    'id' => $bannerPositionId,
                ]
            )
        );

        $builder = $filterBuilder
            ->addComparisonFilter('banner_position_id', '=', $bannerPositionId);

        if (isset($isActive)) {
            $builder->addComparisonFilter('is_active', '=', (int) $isActive);
        }

        return $builder->buildUrl();
    }
}
