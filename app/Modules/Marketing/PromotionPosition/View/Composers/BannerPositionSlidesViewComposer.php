<?php

namespace App\Modules\Marketing\PromotionPosition\View\Composers;

use App\Modules\Marketing\PromotionPosition\Entities\BannerPosition;
use App\Services\FilterBuilderService;
use Illuminate\View\View;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class BannerPositionSlidesViewComposer
{
    private FilterBuilderService $filterBuilder;

    public function __construct()
    {
        $this->filterBuilder = new FilterBuilderService(
            safe_route('marketing.banner-position.banner.list')
        );
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function compose(View $view): void
    {
        $bannerPositionId = $this->getBannerPosition($view) ?? $this->getBannerPositionIdFromQueryString();

        if ($bannerPositionId === null) return;

        $view->with([
            'bannerStatusUrls' => $this->generateBannerUrls($bannerPositionId),
            'bannerPosition' => BannerPosition::find($bannerPositionId),
        ]);
    }

    private function getBannerPosition(View $view)
    {
        $data = $view->getData()['data'];

        if (empty($data->result) || $data->result->isEmpty()) return null;

        return $data->result->getCollection()->first()->banner_position_id;
    }

    private function generateBannerUrls(int $bannerPositionId): \Illuminate\Support\Collection
    {
        return collect([
            'all' => $this->createFilteredUrl($bannerPositionId),
            'active' => $this->createFilteredUrl($bannerPositionId, true),
            'inactive' => $this->createFilteredUrl($bannerPositionId, false)
        ]);
    }

    private function createFilteredUrl(int $bannerPositionId, bool $isActive = null): string
    {
        $builder = $this->filterBuilder
            ->addComparisonFilter('banner_position_id', '=', $bannerPositionId);

        if (isset($isActive)) $builder->addComparisonFilter('is_active', '=', (int) $isActive);

        return $builder->buildUrl();
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    private function getBannerPositionIdFromQueryString(): ?int
    {
        $search = request()->get('search');
        if (empty($search)) return null;

        $result = [];
        parse_str(str_replace([':', ';'], ['=', '&'], $search), $result);

        return isset($result['banner_position_id'])
            ? (int) $result['banner_position_id']
            : null;
    }
}
